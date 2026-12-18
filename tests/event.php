<?php

namespace Test\Event;
use \Exception;
use StarkInfra\Event;
use StarkInfra\Event\Attempt;
use StarkCore\Error\InvalidSignatureError;


class TestEvent
{
    const CONTENT = '{"event": {"attempt": 0, "created": "2026-12-18T19:57:40.294792+00:00", "delivered": null, "deliveredTo": [], "dependencyId": null, "id": "5228530168758272", "log": {"created": "2026-12-18T19:57:38.282416+00:00", "errors": [], "id": "6633057161314304", "request": {"amount": 10000, "cashAmount": 100, "cashierBankCode": "32160637", "cashierType": "merchant", "created": "2026-12-18T19:57:38.247288+00:00", "description": "A Lannister always pays his debts", "disputeId": "", "endToEndId": "E321606372025121822467iUGqgo0011", "externalId": "", "fee": 0, "flow": "in", "id": "4963650352709632", "initiatorTaxId": "", "method": "manual", "priority": "high", "reason": null, "receiverAccountNumber": "00000", "receiverAccountType": "checking", "receiverBankCode": "32160637", "receiverBranchCode": "0001", "receiverKeyId": "", "receiverName": "Arya Stark", "receiverTaxId": "012.345.678-90", "reconciliationId": "", "requested": "", "senderAccountNumber": "00000", "senderAccountType": "checking", "senderBankCode": "32160637", "senderBranchCode": "0000", "senderName": "jamie Lannister", "senderTaxId": "114.126.049-23", "status": "processing", "tags": [], "updated": "2026-12-18T19:57:38.282444+00:00"}, "type": "processing"}, "nextAttemptTime": "2026-12-18T19:57:40.294792+00:00", "subscription": "pix-request.in", "workspaceId": "4828094443552768"}}';
    const VALID_SIGNATURE = "MEQCIDtq/CWQ2krbcfXEGtUBxRFXYav7BrfirVKh7QXTQaHkAiByxS/LmHyLFHBDsmbFz+v6qbIZYgSAcCkrU4I/WYZ36g==";
    const INVALID_SIGNATURE = "MEYCIQD0oFxFQX0fI6B7oqjwLhkRhkDjrOiD86wjjEKWdzkJbgIhAPNGUUdlNpYBe+npOaHa9WJopzy3WJYl8XJG6f4ek2R/";

    public function queryAndDelete()
    {
        $events = iterator_to_array(Event::query(["limit" => 100, "isDelivered" => true]));
        if (count($events) == 0)
            throw new Exception("failed");
        if (count($events) > 100)
            throw new Exception("failed");
        $event = $events[array_rand($events, 1)];

        if ($event->isDelivered != true)
            throw new Exception("failed");

        $deleted = Event::delete($event->id);

        if (is_null($event->id) | $event->id != $deleted->id) {
            throw new Exception("failed");
        }
    }

    public function queryAttempts()
    {
        $events = iterator_to_array(Event::query(["limit" => 5, "isDelivered" => false]));

        $eventIds = array_map(function ($event) {
            return $event->id;
        }, $events);

        $attempts = iterator_to_array(Attempt::query(["eventIds" => $eventIds]));

        if (count($attempts) == 0)
            throw new Exception("failed");
    }

    public function getAttemptsPage()
    {
        $ids = [];
        $cursor = null;
        for ($i=0; $i < 2; $i++) { 
            list($page, $cursor) = Attempt::page($options = ["limit" => 5, "cursor" => $cursor]);
            foreach ($page as $attempt) {
                if (in_array($attempt->id, $ids)) {
                    throw new Exception("failed");
                }
                array_push($ids, $attempt->id);
            }
            if ($cursor == null) {
                break;
            }
        }
        if (count($ids) != 10) {
            throw new Exception("failed");
        }
    }

    public function queryGetAndUpdate()
    {
        $events = iterator_to_array(Event::query(["limit" => 1, "isDelivered" => false, "before" => "2030-01-01"]));

        if (count($events) != 1) {
            throw new Exception("failed");
        }

        $event = Event::get($events[0]->id);

        if ($events[0]->id != $event->id) {
            throw new Exception("failed");
        }

        if ($event->isDelivered == true) {
            throw new Exception("failed");
        }

        $event = Event::update($event->id, ["isDelivered" => true]);

        if ($event->isDelivered == false) {
            throw new Exception("failed");
        }
    }

    public function getPage()
    {
        $ids = [];
        $cursor = null;
        for ($i=0; $i < 2; $i++) { 
            list($page, $cursor) = Event::page($options = ["limit" => 5, "cursor" => $cursor]);
            foreach ($page as $event) {
                if (in_array($event->id, $ids)) {
                    throw new Exception("failed");
                }
                array_push($ids, $event->id);
            }
            if ($cursor == null) {
                break;
            }
        }
        if (count($ids) != 10) {
            throw new Exception("failed");
        }
    }
    
    public function parseRight()
    {
        $event_1 = Event::parse(self::CONTENT, self::VALID_SIGNATURE);
        $event_2 = Event::parse(self::CONTENT, self::VALID_SIGNATURE); // using cache

        if ($event_1 != $event_2) {
            throw new Exception("failed");
        }
        if ($event_1->id == null) {
            throw new Exception("failed");
        }
    }

    public function parseWrong()
    {
        $error = false;
        try {
            $event = Event::parse(self::CONTENT, self::INVALID_SIGNATURE);
        } catch (InvalidSignatureError $e) {
            $error = true;
        }

        if (!$error) {
            throw new Exception("failed");
        }
    }

    public function parseMalformed()
    {
        $error = false;
        try {
            $event = Event::parse(self::CONTENT, "something is definitely wrong");
        } catch (InvalidSignatureError $e) {
            $error = true;
        }

        if (!$error) {
            throw new Exception("failed");
        }
    }


    const CONTENT_issuing = '{"event": {"created": "2022-03-23T14:47:02.208326+00:00", "id": "6208344364679168", "log": {"created": "2022-03-23T14:46:58.346182+00:00", "id": "6035120951656448", "invoice": {"amount": 400000, "created": "2022-03-23T14:46:57.899781+00:00", "id": "4909221044813824", "issuingTransactionId": null, "status": "created", "tags": ["war supply", "invoice #1234"], "taxId": "20.018.183/0001-80", "updated": "2022-03-23T14:47:01.785490+00:00"}, "type": "created"}, "subscription": "issuing-invoice", "workspaceId": "5692908409716736"}}';
    const VALID_SIGNATURE_issuing = "MEYCIQDqDvei722n330BU1FqdBJI3yMNtW3yF0YZuyBRDpVpFQIhAPeTBbT7oDyicbU8lkFy0sLTj8FjU0/E+z+zDvYdPF/g";

    public function parseRight_issuing()
    {
        $event_1 = Event::parse(self::CONTENT_issuing, self::VALID_SIGNATURE_issuing);
        $event_2 = Event::parse(self::CONTENT_issuing, self::VALID_SIGNATURE_issuing); // using cache

        if ($event_1 != $event_2) {
            throw new Exception("failed");
        }
        if ($event_1->id == null) {
            throw new Exception("failed");
        }
    }

    public function parseWrong_issuing()
    {
        $error = false;
        try {
            $event = Event::parse(self::CONTENT_issuing, self::INVALID_SIGNATURE);
        } catch (InvalidSignatureError $e) {
            $error = true;
        }

        if (!$error) {
            throw new Exception("failed");
        }
    }

    public function parseMalformed_issuing()
    {
        $error = false;
        try {
            $event = Event::parse(self::CONTENT_issuing, "something is definitely wrong");
        } catch (InvalidSignatureError $e) {
            $error = true;
        }

        if (!$error) {
            throw new Exception("failed");
        }
    }
}

echo "\n\nEvent:";

$test = new TestEvent();

echo "\n\t- query and delete";
$test->queryAndDelete();
echo " - OK";

echo "\n\t- query attempts";
$test->queryAttempts();
echo " - OK";

echo "\n\t- get attempts page";
$test->getAttemptsPage();
echo " - OK";

echo "\n\t- query, get and update";
$test->queryGetAndUpdate();
echo " - OK";

echo "\n\t- get page";
$test->getPage();
echo " - OK";

echo "\n\t- parse right";
$test->parseRight();
echo " - OK";

echo "\n\t- parse wrong";
$test->parseWrong();
echo " - OK";

echo "\n\t- parse malformed";
$test->parseMalformed();
echo " - OK";

echo "\n\t- parse right";
$test->parseRight_issuing();
echo " - OK";

echo "\n\t- parse wrong";
$test->parseWrong_issuing();
echo " - OK";

echo "\n\t- parse malformed";
$test->parseMalformed_issuing();
echo " - OK";