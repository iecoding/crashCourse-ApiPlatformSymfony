<?php 
namespace App\Entity; 

use ApiPlatform\Metadata\ApiResource;
use Doctrine\ORM\Mapping as ORM;

/** 
 * A manufacturer
 */
#[ApiResource]
#[ORM\Entity]
class Manufacturer {
    /** 
     * The manufacturer ID
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    /** 
     * The manufacturer name
     */
    #[ORM\Column(type: "string")]
    private string $name = '';

    /** 
     * The description of the manufacturer
     */
    #[ORM\Column(type: "text")]
    private string $description = '';

    /** 
     * The country code of the manufacturer
     */
    #[ORM\Column(length: 3)]
    private string $countryCode = ''; 

    /** 
     * The date that the manufacturer was listed
     */
    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $listedAt = null;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string 
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @param string $description
     */
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    /**
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    /**
     * @param string $countryCode
     */
    public function setCountryCode(string $countryCode): void
    {
        $this->countryCode = $countryCode;
    }

    /**
     * @return \DateTimeInterface|null
     */
    public function getListedAt(): ?\DateTimeInterface
    {
        return $this->listedAt;
    }

    /**
     * @param \DateTimeInterface|null $listedAt
     */
    public function setListedAt(?\DateTimeInterface $listedAt): void
    {
        $this->listedAt = $listedAt;
    }
}