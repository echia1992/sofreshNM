<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Http;

class ShiipService {


    function authenticate($data){
        try {
            return Http::shiip()->post('/auth/login', $data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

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

    function bookShipment($login_data, $shipment_data){
        try {
            $authorization_key = $this->authenticate($login_data);
            return Http::shiip($authorization_key)->post("/shipments", $shipment_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function assignShipment($login_data, $shipment_id){
        try {
            $authorization_key = $this->authenticate($login_data);
            return Http::shiip($authorization_key)->post(
                "/shipments/externalAssignment/$shipment_id");
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function cancelShipment($id){
        try {
            return Http::shiip()->get(
                "/shipments/externalCancelOrder/$id");
        } catch (\Throwable $th) {
            throw $th;
        }   
    }

    function trackShipment(){
        try {
            return Http::shiip()->get("/shipments/track");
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