<?php 

namespace App\Services;

use App\Repository\ShipmentRepository;
use App\Repository\ShipmentRepositoryImpl;
use App\Dto\ShipmentDto;
use App\Constants\ShipmentConstants;
use Illuminate\Support\Collection;
use Exception;

class ShipmentService
{
    protected ShipmentRepository $shipmentRepository;
    protected ShipmentRepositoryImpl $shipmentRepositoryImpl;

    public function __construct(
        ShipmentRepository $shipmentRepository,
        ShipmentRepositoryImpl $shipmentRepositoryImpl
    )
    {
        $this->shipmentRepository = $shipmentRepository;
        $this->shipmentRepositoryImpl = $shipmentRepositoryImpl;
    }

    public function placeShipmentOrder(ShipmentDto $shipmentDto): ?Collection
    {
        try {
          
            $data = $shipmentDto->toArray();

            $data['price'] = $this->calculatePrice($data['shipment_type'], $data['weight']);

            $shipmentData = $this->shipmentRepository->create($data);

            if (empty($shipmentData)) {
                throw new Exception('Data insertion Failed');
            }

            return collect([
                'message' => 'Shipment placed successfully',
                'data' => $shipmentData
            ]);

        } catch (\Exception $e) {
            return collect([
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function calculatePrice(string $type, float $weight)
    {
        if (!array_key_exists($type, ShipmentConstants::SHIPMENT_TYPE_PRICING)) {
            throw new \InvalidArgumentException('Invalid shipment type');
        }

        $pricePerKg = ShipmentConstants::SHIPMENT_TYPE_PRICING[$type];
        return $weight * $pricePerKg;
    }
}
