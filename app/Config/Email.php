<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'yippiebluu@gmail.com';
    public string $fromName   = 'Early Warning System';
    public string $recipients = '';

    public string $protocol   = 'smtp';
    public string $SMTPHost   = 'smtp.gmail.com';
    public string $SMTPUser   = 'yippiebluu@gmail.com';
    public string $SMTPPass   = 'jjaf bidj fcrq icfn';
    public int    $SMTPPort   = 587;
    public string $SMTPCrypto = 'tls';

    public string $mailType = 'html';
    public string $charset = 'UTF-8';
    public bool $wordWrap = true;
}
