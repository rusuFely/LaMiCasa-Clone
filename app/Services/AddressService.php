<?php

class AddressService
{
    private Address $addressModel;

    public function __construct(Address $addressModel)
    {
        $this->addressModel = $addressModel;
    }

    // Obținerea adresei
    public function getByUserId(int $userId): ?array
    {
        return $this->addressModel->findByUserId($userId);
    }

    // Validarea și salvarea adresei
    public function save(
        int $userId,
        string $region,
        string $city,
        string $street,
        string $postalCode
    ): void {

        // Validarea raionului
        if (empty($region)) {
            throw new Exception("Introduceți raionul.");
        }

        if (preg_match('/^.{1,100}$/us', $region) !== 1) {
            throw new Exception("Raionul poate conține maximum 100 de caractere.");
        }

        // Validarea localității
        if (empty($city)) {
            throw new Exception("Introduceți localitatea.");
        }

        if (preg_match('/^.{1,100}$/us', $city) !== 1) {
            throw new Exception("Localitatea poate conține maximum 100 de caractere.");
        }

        // Validarea străzii
        if (empty($street)) {
            throw new Exception("Introduceți strada și numărul casei.");
        }

        if (preg_match('/^.{1,255}$/us', $street) !== 1) {
            throw new Exception("Adresa poate conține maximum 255 de caractere.");
        }

        // Validarea codului poștal
        if (empty($postalCode)) {
            throw new Exception("Introduceți codul poștal.");
        }

        if (!preg_match('/^MD-[0-9]{4}$/', $postalCode)) {
            throw new Exception("Codul poștal trebuie să aibă formatul MD-XXXX.");
        }

        // Salvarea adresei
        $this->addressModel->save(
            $userId,
            $region,
            $city,
            $street,
            $postalCode
        );
    }
}
