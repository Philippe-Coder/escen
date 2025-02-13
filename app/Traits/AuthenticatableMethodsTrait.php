<?php

namespace App\Traits;

trait AuthenticatableMethodsTrait
{

	/**
	 * Get the unique identifier for the user.
	 *
	 * @return mixed
	 */
	public function getAuthIdentifier(): mixed
	{
		return $this->getKey();
	}

	/**
	 * Get the name of the unique identifier for the user.
	 *
	 * @return string
	 */
	public function getAuthIdentifierName(): string
	{
		return 'id'; // Le champ utilisé pour l'identification
	}

	/**
	 * Get the password for the user.
	 *
	 * @return string
	 */
	public function getAuthPassword(): string
	{
		return $this->getAttribute("password");
	}

	/**
	 * Get the token value for the "remember me" session.
	 *
	 * @return string
	 */
	public function getRememberToken(): string
	{
		return $this->getAttribute("remember_token");
	}

	/**
	 * Set the token value for the "remember me" session.
	 *
	 * @param string $value
	 * @return void
	 */
	public function setRememberToken($value): void
	{
		$this->setAttribute("remember_token", $value);
	}

	/**
	 * Get the name of the "remember me" token.
	 *
	 * @return string
	 */
	public function getRememberTokenName(): string
	{
		return 'remember_token';
	}

	/**
	 * Get the email address used for password resets.
	 *
	 * @return string
	 */
	public function getEmailForPasswordReset(): string
	{
		return $this->getAttribute("email");
	}

	public function getAuthPasswordName(): string
	{
		return "password";
	}
}
