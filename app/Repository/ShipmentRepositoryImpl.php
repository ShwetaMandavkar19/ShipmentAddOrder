<?php 

namespace App\Repository;

use App\Repository\ShipmentRepository;
use App\Models\Shipments;

class ShipmentRepositoryImpl implements ShipmentRepository
{
    public function create(array $data)
    {
        return Shipments::create($data);
    }

}