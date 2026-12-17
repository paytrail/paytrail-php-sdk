<?php

declare(strict_types=1);

namespace Paytrail\SDK\Model;

/**
 * Card details returned by Paytrail when available for a card payment.
 *
 * @see https://docs.paytrail.com/#/?id=cardinfo
 */
class CardInfo
{
    /** @var string|null */
    private $partialPan;

    /** @var string|null */
    private $countryCode;

    /** @var string|null */
    private $bin;

    public function __construct(?string $partialPan, ?string $countryCode, ?string $bin)
    {
        $this->partialPan = $partialPan;
        $this->countryCode = $countryCode;
        $this->bin = $bin;
    }

    /**
     * Get the last digits of the card's primary account number.
     */
    public function getPartialPan(): ?string
    {
        return $this->partialPan;
    }

    /**
     * Get the ISO 3166-1 alpha-2 country code of the card issuer.
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }

    /**
     * Get the issuer's bank identification number (BIN).
     */
    public function getBin(): ?string
    {
        return $this->bin;
    }
}
