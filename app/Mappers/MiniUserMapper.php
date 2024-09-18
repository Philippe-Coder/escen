<?php

namespace App\Mappers;

class MiniUserMapper
{
	public readonly string $slug;
	public readonly string $lastName;
	public readonly string $firstName;
	public readonly string $email;
	public readonly string $phone;
	public readonly string $gender;
	public readonly string $church;

	public function __construct($user)
	{
		$this->slug = $user->slug;
		$this->lastName = $user->lastname;
		$this->firstName = $user->firstname;
		$this->email = $user->email;
		$this->phone = $user->phone;
		$this->gender = $user->gender->value;
		$this->church = $user->church->name;
	}
}
