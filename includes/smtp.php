<?php
/**
 * Simple SMTP Mailer for sending emails via Gmail
 * No external dependencies required
 */
class SmtpMailer {
    private $server;
    private $port;
    private $username;
    private $password;
    private $socket;
    
    public function __construct($server, $port, $username, $password) {
        $this->server = $server;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
    }
    
    public function send($from, $fromName, $to, $subject, $htmlBody) {
        // Connect to SMTP server
        $this->socket = @fsockopen('tls://' . $this->server, $this->port, $errno, $errstr, 30);
        if (!$this->socket) {
            return ['success' => false, 'error' => "Connection failed: $errstr ($errno)"];
        }
        
        $this->getResponse(); // Read greeting
        
        // EHLO
        $this->sendCommand("EHLO localhost");
        
        // AUTH LOGIN
        $this->sendCommand("AUTH LOGIN");
        $this->sendCommand(base64_encode($this->username));
        $this->sendCommand(base64_encode($this->password));
        
        // MAIL FROM
        $this->sendCommand("MAIL FROM: <{$this->username}>");
        
        // RCPT TO
        $this->sendCommand("RCPT TO: <{$to}>");
        
        // DATA
        $this->sendCommand("DATA");
        
        // Headers and body
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$fromName} <{$from}>\r\n";
        $headers .= "To: {$to}\r\n";
        $headers .= "Subject: {$subject}\r\n";
        $headers .= "Date: " . date('r') . "\r\n";
        
        $message = $headers . "\r\n" . $htmlBody . "\r\n.\r\n";
        fwrite($this->socket, $message);
        $response = $this->getResponse();
        
        // QUIT
        $this->sendCommand("QUIT");
        fclose($this->socket);
        
        if (strpos($response, '250') !== false) {
            return ['success' => true, 'error' => ''];
        }
        return ['success' => false, 'error' => "Mail not accepted: $response"];
    }
    
    private function sendCommand($cmd) {
        fwrite($this->socket, $cmd . "\r\n");
        return $this->getResponse();
    }
    
    private function getResponse() {
        $response = '';
        while ($line = @fgets($this->socket, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }
        return $response;
    }
}
?>
