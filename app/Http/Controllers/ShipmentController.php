<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Dto\ShipmentDto;
use App\Services\ShipmentService;

class ShipmentController extends Controller
{
    public function addOrder(Request $request)
    {
        $shipmentDto = app(ShipmentDto::class);

        $shipmentDto->setSenderName($request['sender_name']);
        $shipmentDto->setReceiverName($request['receiver_name']);
        $shipmentDto->setPickupAddress($request['pickup_address']);
        $shipmentDto->setDeliveryAddress($request['delivery_address']);
        $shipmentDto->setShipmentType($request['shipment_type']);
        $shipmentDto->setWeight($request['weight']);
       


        $shipmentService = app(ShipmentService::class);
        $result = $shipmentService->placeShipmentOrder($shipmentDto);
        return response()->json($result);
    }
}
