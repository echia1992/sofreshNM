<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShiipService {

    function getShipmentRates($data){
        try {
            return Http::shiip()->post('/tariffs/allprice');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getSingleShipmentRates($carrier){
        try {
            return Http::shiip()->post("/tariffs/getpricesingle/$carrier");
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function bookShipment($shipment_data){
        try {
            $shiipAuthService = new ShiipAuthService; 
            $authorization_key = $shiipAuthService();
            return Http::shiip($authorization_key)->post("/shipments", $shipment_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function assignShipment($shipment_id){
        try {
            return Http::shiip()->post(
                "/shipments/externalAssignment/$shipment_id");
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function cancelShipment($id){
        try {
            $shiipAuthService = new ShiipAuthService; 
            $authorization_key = $shiipAuthService();
            return Http::shiip($authorization_key)->get(
                "/shipments/externalCancelOrder/$id");
        } catch (\Throwable $th) {
            throw $th;
        }   
    }

    function trackShipment($reference){
        try {
            $shiipAuthService = new ShiipAuthService; 
            $authorization_key = $shiipAuthService();
            return Http::shiip($authorization_key)->get("/shipments/track?reference=$reference");
        } catch (\Throwable $th) {
            throw $th;
        }   
    }

    function allBookedShipment(){
        try {
            return Http::shiip()->get("/all/orders");
        } catch (\Throwable $th) {
            throw $th;
        } 
    }

    function addressValidation($address){
        try {
            return Http::shiip()->get("/geoaddress/$address");
        } catch (\Throwable $th) {
            throw $th;
        } 
    }

}