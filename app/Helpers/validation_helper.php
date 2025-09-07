<?php

// %%%%%%%%%%%%%%% VALIDATE NAME %%%%%%%%%%%%%%

    function validateText($text, $minTextLimit = 3, $maxTextLimit = 20, $regex = "/^(?=.*[A-Za-z])[\w]+$/"){

        if ($text != NULL){
            $text = trim($text);
            if (!empty($text) && $minTextLimit <= strlen($text) && strlen($text) <= $maxTextLimit){

                $result = preg_match($regex, $text);
                if ($result === 1) {
                    $text = filter_var($text, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
// %%%%%%%%%%%%%%% END - VALIDATE NAME %%%%%%%%%%%%%%




// %%%%%%%%%%%%%%% VALIDATE EMAIL %%%%%%%%%%%%%%
function validateEmail($email){
    if ($email != NULL){
        $email = trim($email);
        if (!empty($email)){

            $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            $email = filter_var($email, FILTER_VALIDATE_EMAIL);
            return !is_bool($email);
        } else {
            return false; // error
        }
    } else {
        return false; // error
    }
}
// %%%%%%%%%%%%%%% END - VALIDATE EMAIL %%%%%%%%%%%%%%




// %%%%%%%%%%%%%%%%%% VALIDATE AND CONFIRM PASSWORD %%%%%%%%%%%%%%%%
function validateAndConfirmPassword($password, $passwordConfirmation){
    if ($password != NULL){

        $password = trim($password);
        $passwordConfirmation = trim($passwordConfirmation);

        if ($password === $passwordConfirmation){
            return validatePassword($password);

        } else {
            return false;
        }
    } else {
        return false;
    }
}
// %%%%%%%%%%%%%%%%%% END - VALIDATE AND CONFIRM PASSWORD %%%%%%%%%%%%%%%%




// %%%%%%%%%%%%%%%%%% VALIDATE PASSWORD %%%%%%%%%%%%%%%%
function validatePassword($password){
    if ($password != NULL){
        $password = trim($password);
        if (!empty($password)){

            $result = preg_match(
                "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#+_°])[a-zA-Z\d@$!%*?&#+_°]{8,}$/",
                $password
            );
            return $result === 1;

        } else {
            return false;
        }
    } else {
        return false;
    }
}
// %%%%%%%%%%%%%%%%%% END - VALIDATE PASSWORD %%%%%%%%%%%%%%%%
