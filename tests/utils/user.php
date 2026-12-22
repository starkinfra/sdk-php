<?php

namespace Test\Utils;
use StarkInfra\ApiClient;


class User
{
    public static function exampleApiClient()
    {
        return new ApiClient([
            "environment" => "sandbox",
            "id" => $_SERVER["SANDBOX_API_CLIENT_ID"],
            "privateKey" => $_SERVER["SANDBOX_API_CLIENT_PRIVATE_KEY"]
        ]);
    }
}
