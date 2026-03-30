<?php
/**
 * PHPMailer SMTP class — minimal bundled version for portfolio.
 * Full library: composer require phpmailer/phpmailer
 */
namespace PHPMailer\PHPMailer;

class SMTP
{
    const DEFAULT_PORT     = 25;
    const DEFAULT_SMTP_PORT = 465;
    const MAX_LINE_LENGTH  = 998;
    const LE               = "\r\n";
    const CRLF             = "\r\n";
    const SMTP_CONNECT_TIMEOUT = 30;

    public $Version     = '6.8.1';
    public $SMTP_EOL    = self::LE;
    public $debugoutput = 'echo';
    public $SMTPDebug   = 0;
    public $Timeout     = 300;
    public $Timelimit   = 300;
    public $do_verp     = false;
    public $LastError   = '';

    protected $smtp_conn;
    protected $error    = ['error' => '', 'detail' => '', 'smtp_code' => '', 'smtp_code_ex' => ''];
    protected $helo_rply= null;
    protected $server_caps = null;

    public function connect(string $host, int $port = null, int $timeout = 30, array $options = []): bool
    {
        if (null === $port) { $port = self::DEFAULT_PORT; }
        $errno  = 0;
        $errstr = '';
        $this->smtp_conn = @stream_socket_client(
            $host . ':' . $port,
            $errno, $errstr, $timeout,
            STREAM_CLIENT_CONNECT,
            stream_context_create($options)
        );
        if (!is_resource($this->smtp_conn)) {
            $this->setError('Failed to connect to server', '', $errno, $errstr);
            return false;
        }
        stream_set_timeout($this->smtp_conn, $timeout, 0);
        $announce = $this->get_lines();
        return true;
    }

    public function startTLS(): bool
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) { return false; }
        $crypto = STREAM_CRYPTO_METHOD_TLS_CLIENT;
        if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) {
            $crypto |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
        }
        set_error_handler([$this, 'errorHandler']);
        $result = stream_socket_enable_crypto($this->smtp_conn, true, $crypto);
        restore_error_handler();
        return (bool) $result;
    }

    public function authenticate(string $username, string $password, string $authtype = null, \PHPMailer\PHPMailer\OAuth $OAuth = null): bool
    {
        if (!$this->server_caps) { $this->ehlo(); }
        if ($authtype === null) { $authtype = 'LOGIN'; }
        switch ($authtype) {
            case 'PLAIN':
                if (!$this->sendCommand('AUTH', 'AUTH PLAIN ' . base64_encode("\0" . $username . "\0" . $password), 235)) {
                    return false;
                }
                break;
            case 'LOGIN':
                if (!$this->sendCommand('AUTH', 'AUTH LOGIN', 334)) { return false; }
                if (!$this->sendCommand('User', base64_encode($username), 334)) { return false; }
                if (!$this->sendCommand('Password', base64_encode($password), 235)) { return false; }
                break;
            default:
                $this->setError('Authentication method "' . $authtype . '" is not supported');
                return false;
        }
        return true;
    }

    public function connected(): bool
    {
        if (is_resource($this->smtp_conn)) {
            $sock_status = stream_get_meta_data($this->smtp_conn);
            return !$sock_status['eof'];
        }
        return false;
    }

    public function close(): void
    {
        $this->setError('');
        $this->server_caps = null;
        $this->helo_rply   = null;
        if (is_resource($this->smtp_conn)) {
            fclose($this->smtp_conn);
            $this->smtp_conn = null;
        }
    }

    public function data(string $msg_data): bool
    {
        if (!$this->sendCommand('DATA', 'DATA', 354)) { return false; }
        $lines    = explode("\n", str_replace(["\r\n", "\r"], "\n", $msg_data));
        $field    = substr($lines[0], 0, strpos($lines[0], ':'));
        $in_headers = true;
        $max_len = self::MAX_LINE_LENGTH;
        foreach ($lines as $line) {
            $lines_out = [];
            if ($in_headers && $line === '') { $in_headers = false; }
            while (isset($line[self::MAX_LINE_LENGTH])) {
                $pos = strrpos(substr($line, 0, $max_len), ' ');
                if (!$pos) { $pos = $max_len - 1; $lines_out[] = substr($line, 0, $pos); }
                else { $lines_out[] = substr($line, 0, $pos); }
                $line = substr($line, $pos + 1);
                $max_len = self::MAX_LINE_LENGTH;
            }
            $lines_out[] = $line;
            foreach ($lines_out as $line_out) {
                if (!empty($line_out) && $line_out[0] === '.') { $line_out = '.' . $line_out; }
                $this->client_send($line_out . static::LE);
            }
        }
        return $this->sendCommand('DATA END', '.', 250);
    }

    public function hello(string $host = ''): bool
    {
        return $this->sendHello('EHLO', $host) || $this->sendHello('HELO', $host);
    }

    protected function sendHello(string $hello, string $host): bool
    {
        $noerror = $this->sendCommand($hello, $hello . ' ' . $host, 250);
        $this->helo_rply = $this->last_reply;
        if ($noerror) { $this->parseCapabilities($this->last_reply); }
        return $noerror;
    }

    public function ehlo(): bool { return $this->sendHello('EHLO', ''); }

    public function mail(string $from): bool
    {
        $useVerp = ($this->do_verp ? ' XVERP' : '');
        return $this->sendCommand('MAIL FROM', 'MAIL FROM:<' . $from . '>' . $useVerp, 250);
    }

    public function quit(bool $close_on_error = true): bool
    {
        $noerror = $this->sendCommand('QUIT', 'QUIT', 221);
        $err     = $this->error;
        if ($noerror || $close_on_error) { $this->close(); $this->error = $err; }
        return $noerror;
    }

    public function recipient(string $address, string $dsn = ''): bool
    {
        return $this->sendCommand('RCPT TO', 'RCPT TO:<' . $address . '>', [250, 251]);
    }

    public function reset(): bool { return $this->sendCommand('RESET', 'RSET', 250); }

    protected function sendCommand(string $command, string $commandstring, $expect): bool
    {
        if (!$this->connected()) {
            $this->setError("Called $command without being connected");
            return false;
        }
        $this->client_send($commandstring . static::LE, $command);
        $this->last_reply = $this->get_lines();
        $matches = [];
        if (preg_match('/^(\d{3})[ -]/m', $this->last_reply, $matches)) {
            $code = (int) $matches[1];
        } else { $code = 0; }
        if ((is_array($expect) && in_array($code, $expect, true)) || $code === $expect) { return true; }
        $this->setError("$command command failed", $this->last_reply, $code);
        return false;
    }

    public function sendAndMail(string $from): bool { return $this->sendCommand('SAML', 'SAML FROM:<' . $from . '>', 250); }
    public function verify(string $name): bool { return $this->sendCommand('VRFY', "VRFY $name", [250, 251]); }
    public function noop(): bool { return $this->sendCommand('NOOP', 'NOOP', 250); }
    public function turn(): bool { $this->setError('This method, TURN, is deprecated and not implemented'); return false; }

    public function client_send(string $data, string $verbose = ''): int|bool
    {
        return fwrite($this->smtp_conn, $data);
    }

    public function getError(): array { return $this->error; }
    public function getServerExtList(): ?array { return $this->server_caps; }
    public function getServerExt(string $name): mixed
    {
        if (!$this->server_caps || !array_key_exists($name, $this->server_caps)) { return null; }
        return $this->server_caps[$name];
    }
    public function getLastReply(): string { return $this->last_reply ?? ''; }

    protected function get_lines(): string
    {
        if (!is_resource($this->smtp_conn)) { return ''; }
        $data    = '';
        $endtime = 0;
        stream_set_timeout($this->smtp_conn, $this->Timeout);
        if ($this->Timelimit > 0) { $endtime = time() + $this->Timelimit; }
        $selR = [$this->smtp_conn];
        $selW = null;
        while (is_resource($this->smtp_conn) && !feof($this->smtp_conn)) {
            if (!stream_select($selR, $selW, $selW, $this->Timelimit)) { break; }
            $str   = @fgets($this->smtp_conn, 515);
            $data .= $str;
            if (isset($str[3]) && $str[3] === ' ') { break; }
            $info = stream_get_meta_data($this->smtp_conn);
            if ($info['timed_out']) { break; }
            if ($endtime && time() > $endtime) { break; }
        }
        return $data;
    }

    protected function setError(string $message, string $detail = '', string $smtp_code = '', string $smtp_code_ex = ''): void
    {
        $this->error = ['error' => $message, 'detail' => $detail, 'smtp_code' => $smtp_code, 'smtp_code_ex' => $smtp_code_ex];
        $this->LastError = $message;
    }

    protected function parseCapabilities(string $resp): void
    {
        $this->server_caps = [];
        foreach (explode("\n", $resp) as $line) {
            $line = trim($line);
            if ($line && preg_match('/^[0-9]{3}[ -](.*)/', $line, $m)) {
                $parts = explode(' ', $m[1]);
                $cap   = strtoupper(array_shift($parts));
                $this->server_caps[$cap] = $parts ?: true;
            }
        }
    }

    protected function errorHandler(int $errno, string $errmsg): void
    {
        $this->setError('Connection failed.', $errmsg);
    }

    protected string $last_reply = '';
}
