<?php

namespace Test\CreditNoteTemplateReplacements;
use Exception;
use DateTime;
use DateInterval;
use StarkCore\Utils\API;
use StarkInfra\CreditNote;
use StarkInfra\CreditSigner;

require_once("vendor/autoload.php");


// Offline: the requests to the sandbox are in tests/creditNote.php.
class TestCreditNoteTemplateReplacements
{
    private function buildParams()
    {
        return [
            "templateId" => "0123456789101112",
            "name" => "Jamie Lannister",
            "taxId" => "012.345.678-90",
            "nominalAmount" => 100000,
            "scheduled" => (new DateTime())->add(new DateInterval("P1D"))->format("Y-m-d"),
            "payment" => new CreditNote\Transfer([
                "bankCode" => "60701190",
                "branchCode" => "7248",
                "accountNumber" => "5005482-1",
                "taxId" => "594.739.480-42",
                "name" => "Jamie Lannister"
            ]),
            "invoices" => [new CreditNote\Invoice(["amount" => 120000])],
            "signers" => [new CreditSigner([
                "contact" => "jamie.lannister@gmail.com",
                "method" => "link",
                "name" => "Jamie Lannister"
            ])],
            "externalId" => "php-offline-test",
            "streetLine1" => "Rua ABC",
            "streetLine2" => "Ap 123",
            "district" => "Jardim Paulista",
            "city" => "Sao Paulo",
            "stateCode" => "SP",
            "zipCode" => "01234-567",
        ];
    }

    private function buildNote($templateReplacements = null)
    {
        $params = $this->buildParams();
        if (!is_null($templateReplacements)) {
            $params["templateReplacements"] = $templateReplacements;
        }
        return new CreditNote($params);
    }

    private function serialize($note)
    {
        return json_decode(json_encode(["notes" => [API::apiJson($note, "CreditNote")]]), true)["notes"][0];
    }

    public function testSendsTemplateReplacementsWithKeysIntact()
    {
        $replacements = [
            "guarantorName" => "Jon Snow",
            "guarantorTaxId" => "012.345.678-90",
            "guarantorAddress" => "Av. Paulista, 200 - Bela Vista - Sao Paulo, SP"
        ];
        $sent = $this->serialize($this->buildNote($replacements));
        if (!array_key_exists("templateReplacements", $sent)) {
            throw new Exception("templateReplacements was not sent");
        }
        if ($sent["templateReplacements"] !== $replacements) {
            throw new Exception("keys or values changed: " . json_encode($sent["templateReplacements"]));
        }
    }

    public function testNestedNullValuesAreNotSent()
    {
        $sent = $this->serialize($this->buildNote(["guarantorName" => "Jon Snow", "guarantorEmail" => null]));
        if ($sent["templateReplacements"] !== ["guarantorName" => "Jon Snow"]) {
            throw new Exception("nested null must not be sent: " . json_encode($sent["templateReplacements"]));
        }
    }

    public function testOmitsTemplateReplacementsWhenAbsent()
    {
        $sent = $this->serialize($this->buildNote());
        if (array_key_exists("templateReplacements", $sent)) {
            throw new Exception("templateReplacements must not be sent when absent");
        }
    }

    public function testObjectAndRawArraySendTheSamePayload()
    {
        $replacements = [
            "guarantorName" => "Jon Snow",
            "guarantorTaxId" => "012.345.678-90",
            "_internalNote" => "kept as written"
        ];
        $fromArray = $this->serialize($this->buildNote($replacements));
        $fromObject = $this->serialize($this->buildNote(new CreditNote\TemplateReplacements($replacements)));
        if ($fromObject["templateReplacements"] !== $replacements) {
            throw new Exception("object changed keys or values: " . json_encode($fromObject["templateReplacements"]));
        }
        if ($fromObject !== $fromArray) {
            throw new Exception("object and raw array must send the same payload");
        }
    }

    public function testObjectDropsNestedNullValues()
    {
        $replacements = new CreditNote\TemplateReplacements(["guarantorName" => "Jon Snow", "guarantorEmail" => null]);
        $sent = $this->serialize($this->buildNote($replacements));
        if ($sent["templateReplacements"] !== ["guarantorName" => "Jon Snow"]) {
            throw new Exception("nested null must not be sent: " . json_encode($sent["templateReplacements"]));
        }
    }

    public function testEmptyOrAllNullIsOmitted()
    {
        $empties = [
            [],
            new CreditNote\TemplateReplacements(),
            ["guarantorName" => null],
            ["guarantorName" => ["guarantorEmail" => null]],
            new CreditNote\TemplateReplacements(["guarantorName" => null])
        ];
        foreach ($empties as $empty) {
            $sent = $this->serialize($this->buildNote($empty));
            if (array_key_exists("templateReplacements", $sent)) {
                throw new Exception("empty replacements must not be sent: " . json_encode($sent["templateReplacements"]));
            }
            if (!is_null($this->buildNote($empty)->templateReplacements)) {
                throw new Exception("empty replacements must stay null on the note");
            }
        }
    }

    public function testExplicitNullIsAccepted()
    {
        $note = new CreditNote(array_merge($this->buildParams(), ["templateReplacements" => null]));
        if (!is_null($note->templateReplacements)) {
            throw new Exception("an explicit null must leave templateReplacements null");
        }
        if (array_key_exists("templateReplacements", $this->serialize($note))) {
            throw new Exception("an explicit null must not be sent");
        }
    }

    public function testRejectsList()
    {
        try {
            $this->buildNote(["Jon Snow"]);
        } catch (Exception $error) {
            return;
        }
        throw new Exception("a list must be rejected");
    }

    public function testKeepsNestedValuesThatHaveSomethingToSend()
    {
        $replacements = ["guarantor" => ["name" => "Jon Snow", "email" => null]];
        $sent = $this->serialize($this->buildNote($replacements));
        if ($sent["templateReplacements"] !== ["guarantor" => ["name" => "Jon Snow"]]) {
            throw new Exception("nested value changed: " . json_encode($sent["templateReplacements"]));
        }
    }

    public function testRawArrayBecomesTemplateReplacements()
    {
        $note = $this->buildNote(["guarantorName" => "Jon Snow"]);
        if (!($note->templateReplacements instanceof CreditNote\TemplateReplacements)) {
            throw new Exception("raw array must be converted to CreditNote\\TemplateReplacements");
        }
        $instance = new CreditNote\TemplateReplacements(["guarantorName" => "Jon Snow"]);
        if ($this->buildNote($instance)->templateReplacements !== $instance) {
            throw new Exception("an instance must be kept as given");
        }
    }

    public function testRejectsUnsupportedType()
    {
        foreach (["guarantorName=Jon", 42, new \stdClass()] as $invalid) {
            try {
                $this->buildNote($invalid);
            } catch (Exception $error) {
                continue;
            }
            throw new Exception("an unsupported type must be rejected: " . gettype($invalid));
        }
    }

    public function testKeepsEveryKeyOfTheResponse()
    {
        $response = [
            "guarantorName" => "Jon Snow",
            "guarantorTaxId" => "012.345.678-90",
            "someKeyNobodyDeclared" => "still here",
            "_underscored" => "still here too"
        ];
        $echoed = $this->serialize($this->buildNote());
        $echoed["templateReplacements"] = $response;
        $parsed = API::fromApiJson(function ($array) { return new CreditNote($array); }, $echoed);
        $templateReplacements = $parsed->templateReplacements;
        if (!($templateReplacements instanceof CreditNote\TemplateReplacements)) {
            throw new Exception("response field must be a CreditNote\\TemplateReplacements");
        }
        if (get_object_vars($templateReplacements) !== $response) {
            throw new Exception("a response key was lost: " . json_encode(get_object_vars($templateReplacements)));
        }
        if ($templateReplacements->someKeyNobodyDeclared !== "still here") {
            throw new Exception("response key not readable as attribute");
        }
        $sent = $this->serialize($parsed);
        if ($sent["templateReplacements"] !== $response) {
            throw new Exception("response keys must serialize back: " . json_encode($sent["templateReplacements"]));
        }
    }

    public function testAbsentResponseFieldStaysNull()
    {
        $echoed = $this->serialize($this->buildNote());
        $parsed = API::fromApiJson(function ($array) { return new CreditNote($array); }, $echoed);
        if (!is_null($parsed->templateReplacements)) {
            throw new Exception("absent field must stay null");
        }
    }
}

$test = new TestCreditNoteTemplateReplacements();
$test->testSendsTemplateReplacementsWithKeysIntact();
$test->testNestedNullValuesAreNotSent();
$test->testOmitsTemplateReplacementsWhenAbsent();
$test->testObjectAndRawArraySendTheSamePayload();
$test->testObjectDropsNestedNullValues();
$test->testEmptyOrAllNullIsOmitted();
$test->testExplicitNullIsAccepted();
$test->testRejectsList();
$test->testKeepsNestedValuesThatHaveSomethingToSend();
$test->testRawArrayBecomesTemplateReplacements();
$test->testRejectsUnsupportedType();
$test->testKeepsEveryKeyOfTheResponse();
$test->testAbsentResponseFieldStaysNull();
echo "\n\nCreditNote templateReplacements:\n\t- request payload, omission when absent, typed sub-resource and response keys - OK\n";
