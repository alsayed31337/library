<?php

class validator_result {
    public $content;
    public string $message;
    public bool $is_error;

    public function __construct($content, string $message, bool $is_error) {
        $this->content = $content;
        $this->message = $message;
        $this->is_error = $is_error;
    }
}


function validator_phone_number(string $phone_number, $country_code = null): bool {
    return false;
}

function validator_email(string $email): \validator_result {
    // Uses RFC822 some RFC5321 complient emails will fail
    if ($email == "") $result = new validator_result(null, "Email is empty", true);
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $result = new validator_result(null, "Email is invalid", true);
    else $result = new validator_result($email, "", false);
    
    return $result;
}

function validator_username(string $value): \validator_result {
    if ($value == "") $result = new validator_result(null, "Username is empty", true);
    else $result = new validator_result($value, "", false);
    
    return $result;
}

function validator_password(string $value): \validator_result {
    if ($value == "") $result = new validator_result(null, "Password is empty", true);
    elseif (8 > strlen($value)) $result = new validator_result(null, "Password is shorter than 8 characters", true);
    else $result = new validator_result($value, "", false);
    
    return $result;
}
