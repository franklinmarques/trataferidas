<?php

namespace App\Services;

/**
 * A simple CSRF class to protect forms against CSRF attacks. The class uses
 * PHP sessions for storage.
 *
 * @author Raahul Seshadri
 *
 */
class CSRF_Protect
{
    /**
     * The namespace for the session variable and form inputs
     * @var string
     */
    private string $namespace;

    /**
     * Initializes the session variable name, starts the session if not already so,
     * and initializes the token
     *
     * @param string $namespace
     */
    public function __construct(string $namespace = '_csrf')
    {
        $this->namespace = $namespace;
        self::setSession();
        $this->setToken();
    }

    public static function setSession(): void
    {
        if (isset($_COOKIE['trataferidas-uuid']) and session_status() !== PHP_SESSION_ACTIVE) {
            session_name('trataferidas-uuid');
            session_start();
        }
    }

    /**
     * Return the token from persistent storage
     *
     * @return string
     */
    public function getToken(): string
    {
        return $this->readTokenFromStorage();
    }

    /**
     * Verify if supplied token matches the stored token
     *
     * @param string $userToken
     * @return boolean
     */
    public function isTokenValid(string $userToken): bool
    {
        return ($userToken === $this->readTokenFromStorage());
    }

    /**
     * Echoes the HTML input field with the token, and namespace as the
     * name of the field
     */
    public function echoInputField(): void
    {
        $token = $this->getToken();
        echo "<input type=\"hidden\" name=\"$this->namespace\" value=\"$token\" />";
    }

    /**
     * Verifies whether the post token was set, else dies with error
     */
    public function verifyRequest(): void
    {
        if (!$this->isTokenValid($_POST[$this->namespace])) {
            die("CSRF validation failed.");
        }
    }

    /**
     * Generates a new token value and stores it in persisent storage, or else
     * does nothing if one already exists in persisent storage
     */
    private function setToken(): void
    {
        $storedToken = $this->readTokenFromStorage();

        if ($storedToken === '') {
            $token = md5(uniqid(rand(), true));
            $this->writeTokenToStorage($token);
        }
    }

    /**
     * Reads token from persistent storage
     * @return string
     */
    private function readTokenFromStorage(): string
    {
        return $_SESSION[$this->namespace] ?? '';
    }

    /**
     * Writes token to persistent storage
     */
    private function writeTokenToStorage($token): void
    {
        $_SESSION[$this->namespace] = $token;
    }

    public static function setCookie($time = 0): void
    {
        $options = [
            'expires' => $time,
            'path' => '/',
            'domain' => '', // leading dot for compatibility or use subdomain
            'secure' => true,     // or false
            'httponly' => true,    // or false
            'sameSite' => 'Lax' // None || Lax  || Strict
        ];
        setcookie('trataferidas-uuid', session_id(), $options);
    }
}
