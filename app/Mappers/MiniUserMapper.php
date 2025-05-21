<?php

namespace App\Mappers;

readonly class MiniUserMapper
{

	public string $slug;
	public string $lastName;
	public string $firstName;
	public string $email;
	public string $phone;
	public string $gender;
	public string $church;
	public string $profile;
	public string $publicKey;
	public string $privateEncryptedKey;
	public int $rateSumAsInitiator;
	public int $rateCountAsInitiator;
	public int $rateSumAsAppliquant;
	public int $rateCountAsAppliquant;

	public function __construct($user)
	{
		$this->slug = $user->slug;
		$this->lastName = $user->lastname;
		$this->firstName = $user->firstname;
		$this->email = $user->email;
		$this->phone = $user->phone;
		$this->gender = $user->gender->value;
		$this->church = $user->church->name;
		$this->profile = get_file_url($user->getProfilePicture());
		$this->publicKey = $user->public_key;
		$this->privateEncryptedKey = $user->private_encrypted_key;

		$this->rateSumAsInitiator = $user->initiator_score_sum;
		$this->rateCountAsInitiator = $user->initiator_score_count;
		$this->rateSumAsAppliquant = $user->appliquant_score_sum;
		$this->rateCountAsAppliquant = $user->appliquant_score_count;
	}
}
