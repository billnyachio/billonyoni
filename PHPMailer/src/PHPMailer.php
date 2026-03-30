<?php
/**
 * PHPMailer - PHP email creation and transport class.
 * Minimal bundled version for portfolio contact form.
 * For production: composer require phpmailer/phpmailer
 */
namespace PHPMailer\PHPMailer;

class PHPMailer
{
    const CHARSET_ASCII   = 'us-ascii';
    const CHARSET_ISO88591= 'iso-8859-1';
    const CHARSET_UTF8    = 'utf-8';
    const CONTENT_TYPE_PLAINTEXT          = 'text/plain';
    const CONTENT_TYPE_TEXT_CALENDAR      = 'text/calendar';
    const CONTENT_TYPE_TEXT_HTML          = 'text/html';
    const CONTENT_TYPE_MULTIPART_ALTERNATIVE = 'multipart/alternative';
    const CONTENT_TYPE_MULTIPART_MIXED    = 'multipart/mixed';
    const CONTENT_TYPE_MULTIPART_RELATED  = 'multipart/related';
    const ENCODING_7BIT   = '7bit';
    const ENCODING_UTF8   = 'utf-8';
    const ENCODING_8BIT   = '8bit';
    const ENCODING_BASE64 = 'base64';
    const ENCODING_QUOTED_PRINTABLE = 'quoted-printable';

    public bool $exceptions = false;
    public string $CharSet  = self::CHARSET_UTF8;
    public string $ContentType = self::CONTENT_TYPE_PLAINTEXT;
    public string $Encoding = self::ENCODING_8BIT;
    public string $ErrorInfo = '';
    public string $From    = '';
    public string $FromName= '';
    public string $Sender  = '';
    public string $Subject = '';
    public string $Body    = '';
    public string $AltBody = '';
    public string $Ical    = '';
    public string $WordWrap= '';
    public string $Mailer  = 'mail';
    public string $Sendmail= '/usr/sbin/sendmail';
    public bool $SingleTo  = false;
    public bool $do_verp   = false;
    public bool $SingleToArray = false;
    public bool $SMTPKeepAlive = false;
    public bool $SMTPAutoTLS   = true;
    public bool $SMTPAuth      = false;
    public bool $SMTPSecure    = false;
    public string $AuthType    = '';
    public string $Host        = 'localhost';
    public int $Port           = 25;
    public string $Hostname    = '';
    public string $MessageID   = '';
    public string $MessageDate = '';
    public string $Username    = '';
    public string $Password    = '';
    public int $SMTPDebug      = 0;
    public int $Timeout        = 300;
    public int $dsn_notifications_from = 0;
    public string $action_function     = '';
    public string $XMailer    = '';
    public bool $UseSendmailOptions = true;
    public ?SMTP $smtp        = null;
    public array $to          = [];
    public array $cc          = [];
    public array $bcc         = [];
    public array $ReplyTo     = [];
    public array $all_recipients = [];
    public array $recipients  = [];
    public array $attachment  = [];
    public array $CustomHeader= [];
    public string $lastMessageID = '';
    public string $message_type  = '';
    public array $boundary    = [];
    public array $language    = [];
    public int $error_count   = 0;
    public string $sign_cert_file  = '';
    public string $sign_key_file   = '';
    public string $sign_extracerts_file = '';
    public string $sign_key_pass   = '';
    public bool $exceptions_bool    = false;
    public array $SMTPOptions  = [];
    protected string $LE = "\r\n";

    public function __construct(bool $exceptions = null)
    {
        if ($exceptions !== null) { $this->exceptions = (bool)$exceptions; }
        $this->Hostname = gethostname() ?: 'localhost';
    }

    public function isSMTP(): void  { $this->Mailer = 'smtp'; }
    public function isMail(): void  { $this->Mailer = 'mail'; }
    public function isSendmail(): void { $this->Mailer = 'sendmail'; }
    public function isQmail(): void { $this->Sendmail = '/var/qmail/bin/qmail-inject'; $this->Mailer = 'qmail'; }
    public function isHTML(bool $isHtml = true): void
    {
        if ($isHtml) {
            $this->ContentType = static::CONTENT_TYPE_TEXT_HTML;
        } else {
            $this->ContentType = static::CONTENT_TYPE_PLAINTEXT;
        }
    }

    public function addAddress(string $address, string $name = ''): bool
    {
        return $this->addOrEnqueueAnAddress('to', $address, $name);
    }
    public function addCC(string $address, string $name = ''): bool
    {
        return $this->addOrEnqueueAnAddress('cc', $address, $name);
    }
    public function addBCC(string $address, string $name = ''): bool
    {
        return $this->addOrEnqueueAnAddress('bcc', $address, $name);
    }
    public function addReplyTo(string $address, string $name = ''): bool
    {
        return $this->addOrEnqueueAnAddress('Reply-To', $address, $name);
    }

    protected function addOrEnqueueAnAddress(string $kind, string $address, string $name): bool
    {
        $address = trim($address);
        $name    = trim(preg_replace('/[\r\n]+/', '', $name));
        if (!$this->validateAddress($address)) {
            $this->setError("Invalid address: $address");
            return false;
        }
        $idx = strtolower($address);
        if ('Reply-To' === $kind) {
            $this->ReplyTo[$idx] = [$address, $name];
        } else {
            if (!isset($this->all_recipients[$idx])) {
                $this->all_recipients[$idx] = true;
                $this->{$kind}[]  = [$address, $name];
                $this->recipients[] = [$address, $name];
            }
        }
        return true;
    }

    public static function validateAddress(string $address, string $patternselect = 'auto'): bool
    {
        return (bool) filter_var($address, FILTER_VALIDATE_EMAIL);
    }

    public function setFrom(string $address, string $name = '', bool $auto = true): bool
    {
        $address = trim($address);
        $name    = trim(preg_replace('/[\r\n]+/', '', $name));
        if (!$this->validateAddress($address)) {
            $this->setError("Invalid address: $address"); return false;
        }
        $this->From     = $address;
        $this->FromName = $name;
        if ($auto && empty($this->Sender)) { $this->Sender = $address; }
        return true;
    }

    public function addCustomHeader(string $name, string $value = null): bool
    {
        if ($value === null) {
            if (strpos($name, ':') === false) { return false; }
            [$name, $value] = explode(':', $name, 2);
        }
        $this->CustomHeader[] = [trim($name), trim($value)];
        return true;
    }

    public function send(): bool
    {
        if (!$this->preSend()) { return false; }
        return $this->postSend();
    }

    public function preSend(): bool
    {
        if ((empty($this->to) && empty($this->cc) && empty($this->bcc))) {
            return $this->setError('You must provide at least one recipient email address.');
        }
        if (empty($this->From)) {
            return $this->setError('From address not set.');
        }
        $this->message_type = $this->setMessageType();
        return true;
    }

    protected function setMessageType(): string
    {
        if (!empty($this->attachment)) { return 'alt_attachments'; }
        if (!empty($this->AltBody))   { return 'alt'; }
        return '';
    }

    public function postSend(): bool
    {
        switch ($this->Mailer) {
            case 'sendmail':
            case 'qmail':   return $this->sendmailSend($this->MIMEHeader, $this->MIMEBody);
            case 'smtp':    return $this->smtpSend($this->MIMEHeader, $this->MIMEBody);
            case 'mail':    return $this->mailSend($this->MIMEHeader, $this->MIMEBody);
            default:
                $sendMethod = $this->Mailer . 'Send';
                if (method_exists($this, $sendMethod)) { return $this->{$sendMethod}($this->MIMEHeader, $this->MIMEBody); }
                return $this->setError("Unknown mailer '{$this->Mailer}'.");
        }
    }

    protected function mailSend(string $header, string $body): bool
    {
        $toArr = [];
        foreach ($this->to as $toaddr) { $toArr[] = $this->addrFormat($toaddr); }
        $to = implode(', ', $toArr);
        $params = null;
        if (!empty($this->Sender) && static::validateAddress($this->Sender)) {
            if ($this->UseSendmailOptions) { $params = '-f' . $this->Sender; }
        }
        $result = false;
        if (!empty($this->Sender) && static::validateAddress($this->Sender)) {
            $old_from = ini_get('sendmail_from');
            ini_set('sendmail_from', $this->Sender);
            if ($params === null) {
                $result = mail($to, $this->encodeHeader($this->Subject), $body, $header);
            } else {
                $result = mail($to, $this->encodeHeader($this->Subject), $body, $header, $params);
            }
            if ($old_from !== false) { ini_set('sendmail_from', $old_from); }
        } else {
            $result = mail($to, $this->encodeHeader($this->Subject), $body, $header);
        }
        if (!$result) { return $this->setError('The following From address failed: ' . $this->From); }
        return true;
    }

    protected function sendmailSend(string $header, string $body): bool
    {
        if (!empty($this->Sender) && static::validateAddress($this->Sender)) {
            $sendmail = sprintf('%s -oi -f%s -t', escapeshellcmd($this->Sendmail), escapeshellarg($this->Sender));
        } else {
            $sendmail = sprintf('%s -oi -t', escapeshellcmd($this->Sendmail));
        }
        $handle = popen($sendmail, 'w');
        if ($handle === false) { return $this->setError('Could not execute: ' . $sendmail); }
        fwrite($handle, $header);
        fwrite($handle, $body);
        $result = pclose($handle);
        if ($result !== 0) { return $this->setError('SendMail process error'); }
        return true;
    }

    public function smtpSend(string $header, string $body): bool
    {
        if (!$this->smtpConnect($this->SMTPOptions)) {
            return $this->setError('SMTP connect() failed.');
        }
        $from = $this->Sender ?: $this->From;
        if (!$this->smtp->mail($from)) {
            return $this->setError('SMTP MAIL command failed: ' . implode(', ', array_keys($this->smtp->getError())));
        }
        foreach ([$this->to, $this->cc, $this->bcc] as $togroup) {
            foreach ($togroup as $to) {
                if (!$this->smtp->recipient($to[0])) {
                    $error = $this->smtp->getError();
                    return $this->setError('SMTP RCPT command failed: ' . $error['error'] . ': ' . $error['detail']);
                }
            }
        }
        if (!$this->smtp->data($header . $body)) {
            return $this->setError('SMTP DATA command failed: ' . $this->smtp->getError()['error']);
        }
        if (!$this->SMTPKeepAlive) { $this->smtp->quit(); $this->smtp->close(); }
        return true;
    }

    public function smtpConnect(array $options = []): bool
    {
        if ($this->smtp === null) { $this->smtp = $this->getSMTPInstance(); }
        if ($this->smtp->connected()) { return true; }
        $this->smtp->SMTPDebug   = $this->SMTPDebug;
        $this->smtp->Timeout     = $this->Timeout;
        $hosts = explode(';', $this->Host);
        $lastexception = null;
        foreach ($hosts as $hostentry) {
            $hostinfo = [];
            $prefix   = '';
            $secure   = $this->SMTPSecure;
            $tls      = ($this->SMTPSecure === 'tls');
            if (preg_match('/^(.+):([0-9]+)$/', trim($hostentry), $hostinfo)) {
                $host = $hostinfo[1]; $port = (int)$hostinfo[2];
            } else {
                $host = trim($hostentry); $port = $this->Port;
            }
            if ($this->SMTPSecure === 'ssl' || (empty($this->SMTPSecure) && $port === 465)) {
                $prefix = 'ssl://'; $secure = 'ssl'; $tls = false;
            }
            if ($this->SMTPAutoTLS && $this->SMTPSecure !== 'ssl' && $port !== 465) { $tls = true; }
            if ($this->smtp->connect($prefix . $host, $port, $this->Timeout, $options)) {
                $hello = !empty($this->Hostname) ? $this->Hostname : $this->serverHostname();
                $this->smtp->hello($hello);
                if ($tls) {
                    if (!$this->smtp->startTLS()) {
                        $this->setError('STARTTLS failed');
                        $this->smtp->quit();
                        continue;
                    }
                    $this->smtp->hello($hello);
                }
                if ($this->SMTPAuth) {
                    if (!$this->smtp->authenticate($this->Username, $this->Password, $this->AuthType)) {
                        $this->setError('SMTP authentication failed');
                        $this->smtp->quit();
                        continue;
                    }
                }
                return true;
            }
        }
        $this->smtp->close();
        $this->setError('SMTP connect() failed.');
        return false;
    }

    public function getSMTPInstance(): SMTP { return new SMTP(); }
    public function smtpClose(): void { if ($this->smtp !== null && $this->smtp->connected()) { $this->smtp->quit(); $this->smtp->close(); } }

    public function createMessage(): string { return $this->MIMEBody ?? ''; }

    public function createHeader(): string
    {
        $result = '';
        $result .= $this->headerLine('Date', $this->MessageDate ?: static::rfcDate());
        if (!empty($this->MessageID) && preg_match('/^<.*@.*>$/', $this->MessageID)) {
            $this->lastMessageID = $this->MessageID;
        } else {
            $this->lastMessageID = sprintf('<%s@%s>', $this->uniqueid, $this->serverHostname());
        }
        $result .= $this->headerLine('Message-ID', $this->lastMessageID);
        if (!empty($this->to)) {
            $result .= $this->addrAppend('To', $this->to);
        }
        $from = [];
        $from[] = trim($this->encodeHeader($this->secureHeader($this->FromName)));
        $result .= $this->addrAppend('From', [[$this->From, $this->FromName]]);
        if (!empty($this->cc)) { $result .= $this->addrAppend('Cc', $this->cc); }
        if (!empty($this->ReplyTo)) { $result .= $this->addrAppend('Reply-To', $this->ReplyTo); }
        $result .= $this->headerLine('Subject', $this->encodeHeader($this->secureHeader($this->Subject)));
        $result .= $this->headerLine('X-Mailer', 'PHPMailer/6.8.1');
        foreach ($this->CustomHeader as $header) {
            $result .= $this->headerLine(trim($header[0]), $this->encodeHeader(trim($header[1])));
        }
        $result .= $this->headerLine('MIME-Version', '1.0');
        if (empty($this->AltBody)) {
            $result .= $this->headerLine('Content-Type', $this->ContentType . '; charset=' . $this->CharSet);
            $result .= $this->headerLine('Content-Transfer-Encoding', $this->Encoding);
        } else {
            $result .= $this->headerLine('Content-Type', 'multipart/alternative; boundary="' . ($this->boundary[1] ?? $this->generateId()) . '"');
        }
        return $result;
    }

    public function createBody(): string
    {
        $body = '';
        if (!empty($this->AltBody)) {
            $bid = $this->generateId();
            $this->boundary[1] = $bid;
            $body .= $this->getBoundary($bid, '', static::CONTENT_TYPE_PLAINTEXT, '');
            $body .= static::normalizeBreaks($this->AltBody);
            $body .= $this->LE . $this->LE;
            $body .= $this->getBoundary($bid, '', static::CONTENT_TYPE_TEXT_HTML, '');
            $body .= static::normalizeBreaks($this->Body);
            $body .= $this->LE . $this->LE;
            $body .= '--' . $bid . '--';
        } else {
            $body = static::normalizeBreaks($this->Body);
        }
        return $body;
    }

    protected function getBoundary(string $boundary, string $charSet, string $contentType, string $encoding): string
    {
        $result = '';
        if ($charSet === '') { $charSet = $this->CharSet; }
        if ($contentType === '') { $contentType = $this->ContentType; }
        if ($encoding === '') { $encoding = $this->Encoding; }
        $result .= $this->LE . '--' . $boundary . $this->LE;
        $result .= $this->headerLine('Content-Type', $contentType . '; charset=' . $charSet);
        $result .= $this->headerLine('Content-Transfer-Encoding', $encoding);
        $result .= $this->LE;
        return $result;
    }

    public string $MIMEBody   = '';
    public string $MIMEHeader = '';
    protected string $uniqueid = '';

    public function prepareSend(): bool { return $this->preSend(); }

    protected function generateId(): string { return md5(uniqid((string)mt_rand(), true)); }

    protected static function rfcDate(): string { return date('D, j M Y H:i:s O'); }

    public function addrAppend(string $type, array $addr): string
    {
        $addresses = [];
        foreach ($addr as $address) { $addresses[] = $this->addrFormat($address); }
        return $this->headerLine($type, implode(', ', $addresses));
    }

    public function addrFormat(array $addr): string
    {
        if (empty($addr[1])) { return $this->secureHeader($addr[0]); }
        return $this->encodeHeader($this->secureHeader($addr[1])) . ' <' . $this->secureHeader($addr[0]) . '>';
    }

    public function headerLine(string $name, string $value): string { return $name . ': ' . $value . $this->LE; }
    public function textLine(string $value): string { return $value . $this->LE; }

    protected function secureHeader(string $str): string { return trim(str_replace(["\r", "\n"], '', $str)); }

    public function encodeHeader(string $str, string $position = 'text'): string
    {
        if (preg_match('/[\x80-\xff]/', $str)) {
            return '=?' . $this->CharSet . '?B?' . base64_encode($str) . '?=';
        }
        return $str;
    }

    public static function normalizeBreaks(string $text, string $breaktype = null): string
    {
        $breaktype = $breaktype ?? "\r\n";
        return preg_replace('/(\r\n|\r|\n)/m', $breaktype, $text);
    }

    protected function serverHostname(): string
    {
        if (!empty($this->Hostname)) { return $this->Hostname; }
        if (isset($_SERVER['SERVER_NAME']) && !empty($_SERVER['SERVER_NAME'])) { return $_SERVER['SERVER_NAME']; }
        if (function_exists('gethostname') && gethostname() !== false) { return gethostname(); }
        return 'localhost.localdomain';
    }

    protected function setError(string $msg): bool
    {
        ++$this->error_count;
        $this->ErrorInfo = $msg;
        if ($this->exceptions) { throw new Exception($msg); }
        return false;
    }

    public function clearAddresses(): void { foreach ($this->to as $to) { unset($this->all_recipients[strtolower($to[0])]); } $this->to = []; }
    public function clearCCs(): void { foreach ($this->cc as $cc) { unset($this->all_recipients[strtolower($cc[0])]); } $this->cc = []; }
    public function clearBCCs(): void { foreach ($this->bcc as $bcc) { unset($this->all_recipients[strtolower($bcc[0])]); } $this->bcc = []; }
    public function clearReplyTos(): void { $this->ReplyTo = []; }
    public function clearAllRecipients(): void { $this->to = []; $this->cc = []; $this->bcc = []; $this->all_recipients = []; $this->recipients = []; }
    public function clearAttachments(): void { $this->attachment = []; }
    public function clearCustomHeaders(): void { $this->CustomHeader = []; }

    public function getLastMessageID(): string { return $this->lastMessageID; }
    public function getSmtpErrorMessage(): string { return $this->smtp ? $this->smtp->getLastReply() : ''; }
}
