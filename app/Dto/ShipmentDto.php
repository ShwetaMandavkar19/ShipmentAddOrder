<?php 

namespace App\Dto;

class ShipmentDto
{
    private ?string $senderName = null;
    private ?string $receiverName = null;
    private ?string $pickupAddress = null;
    private ?string $deliveryAddress = null;
    private ?float $weight = 0.0;
    private ?float $price = 0.0;
    private ?string $shipmentType = null;


    public function toArray() : array 
    {
        $collection = [];

        if(isset($this->senderName))
        {
            $collection['sender_name'] = $this->senderName;
        }

         if(isset($this->receiverName))
        {
            $collection['receiver_name'] = $this->receiverName;
        }

         if(isset($this->pickupAddress))
        {
            $collection['pickup_address'] = $this->pickupAddress;
        }

         if(isset($this->deliveryAddress))
        {
            $collection['delivery_address'] = $this->deliveryAddress;
        }

         if(isset($this->weight))
        {
            $collection['weight'] = $this->weight;
        }

         if(isset($this->price))
        {
            $collection['price'] = $this->price;
        }

         if(isset($this->shipmentType))
        {
            $collection['shipment_type'] = $this->shipmentType;
        }

        return $collection;
    }

    /**
     * Get the value of senderName
     */ 
    public function getSenderName(): ?string
    {
        return $this->senderName;
    }

    /**
     * Set the value of senderName
     *
     * @return  self
     */ 
    public function setSenderName(string $senderName): self
    {
        $this->senderName = $senderName;
        return $this;
    }

    /**
     * Get the value of receiverName
     */ 
    public function getReceiverName(): ?string
    {
        return $this->receiverName;
    }

    /**
     * Set the value of receiverName
     *
     * @return  self
     */ 
    public function setReceiverName(string $receiverName): self
    {
        $this->receiverName = $receiverName;
        return $this;
    }

    /**
     * Get the value of pickupaddreess
     */ 
    public function getPickupAddress(): ?string
    {
        return $this->pickupAddress;
    }

    /**
     * Set the value of pickupAddress
     *
     * @return  self
     */ 
    public function setPickupAddress(string $pickupAddress): self
    {
        $this->pickupAddress = $pickupAddress;
        return $this;
    }

    
    /**
     * Get the value of deliveryAddress
     */ 

     public function getDeliveryAddress(): ?string
    {
        return $this->deliveryAddress;
    }

    /**
     * Set the value of deliveryAddreess
     *
     * @return  self
     */ 
    public function setDeliveryAddress(string $deliveryAddress): self
    {
        $this->deliveryAddress = $deliveryAddress;
        return $this;
    }

    /**
     * Get the value of shipmentType
     */ 
    public function getShipmentType(): ?string
    {
        return $this->shipmentType;
    }

    /**
     * Set the value of shipmentType
     *
     * @return  self
     */ 
    public function setShipmentType(string $shipmentType): self
    {
        $this->shipmentType = $shipmentType;
        return $this;
    }


         /**
     * Get the value of price
     */ 
    public function getPrice(): ?float
    {
        return $this->price;
    }

    /**
     * Set the value of price
     *
     * @return  self
     */ 
    public function setPrice(float $price): self
    {
        $this->price = $price;
        return $this;
    }


    /**
     * Get the value of weight
     */ 
    public function getWeight(): ?float
    {
        return $this->weight;
    }

    /**
     * Set the value of weight
     *
     * @return  self
     */ 
    public function setWeight(float $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}