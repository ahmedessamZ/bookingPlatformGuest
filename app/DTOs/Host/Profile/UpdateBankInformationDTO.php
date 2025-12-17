<?php

namespace App\DTOs\Host\Profile;

use App\DTOs\Common\AbstractDTO;

class UpdateBankInformationDTO extends AbstractDTO
{
    protected string $holderName;
    protected string $bankName;
    protected string $accountNumber;
    protected string $iban;

    protected function map(array $data): bool
    {
        $this->holderName = $data['holder_name'];
        $this->bankName = $data['bank_name'];
        $this->accountNumber = $data['account_number'];
        $this->iban = $data['iban'];

        return true;
    }

    public  function getHolderName(): string
    {
        return $this->holderName;
    }

    public  function getBankName(): string
    {
        return $this->bankName;
    }

    public  function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public  function getIban(): string
    {
        return $this->iban;
    }

    public  function getUserId(): string
    {
        return auth('api')->id();
    }
}
