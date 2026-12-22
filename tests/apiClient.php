<?php

namespace Test\ApiClient;
use \Exception;
use StarkInfra\Key;
use Test\Utils\User;
use StarkInfra\Settings;
use StarkInfra\ApiClient;
use StarkInfra\IssuingBalance;
use Test\IssuingCardWithoutHolder\SkipTest;
use function Test\IssuingCardWithoutHolder\assertEqual;
use function Test\IssuingCardWithoutHolder\recordRequest;

require_once("vendor/autoload.php");
include_once("issuingCardWithoutHolder.php");
include_once("tests/utils/user.php");


class TestApiClient
{
    private function buildApiClient($params = [])
    {
        list($privateKey, $publicKey) = Key::create();
        return new ApiClient(array_merge([
            "environment" => "sandbox",
            "id" => "5656565656565656",
            "privateKey" => $privateKey
        ], $params));
    }

    private function assertAccessIdSent($accessId, $request)
    {
        if (!str_contains($request["header"], "Access-Id: " . $accessId . "\r\n")) {
            throw new Exception("Access-Id " . $accessId . " was not sent");
        }
    }

    public function testAccessIdWithoutWorkspace()
    {
        assertEqual("api-client/5656565656565656", $this->buildApiClient()->accessId(), "accessId without workspaceId");
        assertEqual("api-client/5656565656565656", $this->buildApiClient(["workspaceId" => null])->accessId(), "accessId with null workspaceId");
    }

    public function testAccessIdWithWorkspace()
    {
        $apiClient = $this->buildApiClient(["workspaceId" => "4848484848484848"]);
        assertEqual("api-client/5656565656565656/workspace/4848484848484848", $apiClient->accessId(), "accessId");
    }

    public function testReplace()
    {
        $apiClient = $this->buildApiClient(["workspaceId" => "4848484848484848"]);
        $replaced = ApiClient::replace($apiClient, "1212121212121212");
        if (!($replaced instanceof \StarkCore\ApiClient)) {
            throw new Exception("replace must return an ApiClient, got " . get_class($replaced));
        }
        assertEqual("api-client/5656565656565656/workspace/1212121212121212", $replaced->accessId(), "accessId of the new object");
        assertEqual($apiClient->environment, $replaced->environment, "environment of the new object");
        if ($replaced->pem !== $apiClient->pem) {
            throw new Exception("replace must keep the private key");
        }
        assertEqual("4848484848484848", $apiClient->workspaceId, "workspaceId of the original object");
    }

    public function testApiClientAsUserParameter()
    {
        $apiClient = $this->buildApiClient(["workspaceId" => "4848484848484848"]);
        $request = recordRequest(function () use ($apiClient) {
            IssuingBalance::get($apiClient);
        });
        $this->assertAccessIdSent("api-client/5656565656565656/workspace/4848484848484848", $request);
    }

    public function testApiClientAsDefaultUser()
    {
        $previousUser = Settings::getUser();
        Settings::setUser($this->buildApiClient());
        try {
            $request = recordRequest(function () {
                IssuingBalance::get();
            });
        } finally {
            Settings::setUser($previousUser);
        }
        $this->assertAccessIdSent("api-client/5656565656565656", $request);
    }

    public function testInvalidEnvironment()
    {
        try {
            $this->buildApiClient(["environment" => "invalid"]);
        } catch (Exception $error) {
            if (!str_contains($error->getMessage(), "environment")) {
                throw $error;
            }
            return;
        }
        throw new Exception("an invalid environment must be rejected");
    }

    public function testSandboxBalance()
    {
        if (empty($_SERVER["SANDBOX_API_CLIENT_ID"]) || empty($_SERVER["SANDBOX_API_CLIENT_PRIVATE_KEY"])) {
            throw new SkipTest("missing SANDBOX_API_CLIENT_ID or SANDBOX_API_CLIENT_PRIVATE_KEY");
        }
        $balance = IssuingBalance::get(User::exampleApiClient());
        if (is_null($balance->id)) {
            throw new Exception("failed");
        }
    }
}

echo "\n\nApiClient:";

$test = new TestApiClient();
foreach (get_class_methods($test) as $method) {
    echo "\n\t- " . $method;
    try {
        $test->$method();
        echo " - OK";
    } catch (SkipTest $skip) {
        echo " - SKIPPED (" . $skip->getMessage() . ")";
    }
}
