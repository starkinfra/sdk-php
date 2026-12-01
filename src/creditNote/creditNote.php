<?php

namespace StarkInfra;
use StarkCore\Utils\API;
use StarkInfra\Utils\Rest;
use StarkCore\Utils\Checks;
use StarkCore\Utils\Resource;
use StarkCore\Utils\StarkDate;
use StarkInfra\CreditNote\Invoice;
use StarkInfra\CreditNote\Rule;
use StarkInfra\CreditNote\TemplateReplacements;


class CreditNote extends Resource
{

    public $templateId;
    public $name;
    public $taxId;
    public $nominalAmount;
    public $scheduled;
    public $invoices;
    public $payment;
    public $signers;
    public $externalId;
    public $streetLine1;
    public $streetLine2;
    public $district;
    public $city;
    public $stateCode;
    public $zipCode;
    public $paymentType;
    public $rebateAmount;
    public $tags;
    public $expiration;
    public $rules;
    public $templateReplacements;
    public $amount;
    public $documentId;
    public $status;
    public $transactionIds;
    public $workspaceId;
    public $debtorWorkspaceId;
    public $taxAmount;
    public $nominalInterest;
    public $interest;
    public $created;
    public $updated;

    /**
    # CreditNote object

    CreditNotes are used to generate CCB contracts between you and your customers.
    When you initialize a CreditNote, the entity will not be automatically
    created in the Stark Infra API. The 'create' function sends the objects
    to the Stark Infra API and returns the list of created objects.

    ## Parameters (required):
        - templateId [string]: ID of the contract template on which the credit note will be based. ex: "0123456789101112"
        - name [string]: credit receiver's full name. ex: "Edward Stark"
        - taxId [string]: credit receiver's tax ID (CPF or CNPJ). ex: "20.018.183/0001-80"
        - scheduled [Date or string]: date of transfer execution. ex: "2020-03-10"
        - invoices [array of up to 100 Invoice objects or dictionaries]: installments to be paid by the borrower. Each invoice requires "amount" (cents) and accepts optional "due", "fine" (default 2.0), "interest" (default 1.0), "expiration", "descriptions" and "tags" — all invoices in the same CreditNote must share the same fine and interest. ex: [Invoice(), Invoice()]
        - payment [Transfer object or dictionary]: disbursement payment to the credit receiver's account. Do not set an "amount" on it — the disbursed amount is computed by the API from nominalAmount/amount. ex: CreditNote\Transfer()
        - signers [array of CreditSigner objects or dictionaries, max 10]: every person or entity that must sign the contract, each with "name", "contact" and "method". Methods: "link"/"token" (sent to an email or phone contact) or "server"/"organization" (automatic signature over a URL contact). Signers already registered in your credit profile and the SCD signature are appended automatically. ex: [{"name": "Tony Stark", "contact": "tony@starkindustries.com", "method": "link"}]
        - externalId [string]: url safe string that must be unique among all your CreditNotes. ex: "my-internal-id-123456"
        - streetLine1 [string]: credit receiver main address. ex: "Av. Paulista, 200"
        - streetLine2 [string]: credit receiver address complement. ex: "Apto. 123"
        - district [string]: credit receiver address district / neighbourhood. ex: "Bela Vista"
        - city [string]: credit receiver address city. ex: "Rio de Janeiro"
        - stateCode [string]: credit receiver address state. ex: "GO"
        - zipCode [string]: credit receiver address zip code. ex: "01311-200"
        
    ## Parameters (conditionally required):
        - paymentType [string]: payment type, inferred from the payment parameter if it is not a dictionary. ex: "transfer"
        - nominalAmount [integer]: CreditNote value in cents. The nominal_amount parameter is required when amount is not sent. ex: 1234 (= R$ 12.34)
        - amount [integer]: Amount in cents transferred to the credit receiver, before deductions. The amount parameter is required when nominal_amount is not sent. ex: 1234 (= R$ 12.34)
        
    ## Parameters (optional):
        - rebateAmount [integer, default 0]: credit analysis fee deducted from lent amount. ex: 11234 (= R$ 112.34)
        - tags [array of strings, default []]: list of strings for reference when searching for CreditNotes. ex: ["employees", "monthly"]
        - expiration [DateTinterval or integer, default 604800 (7 days)]: time interval in seconds between scheduled date and expiration date.
        - rules [array of CreditNote\Rule objects, default []]: list of CreditNote\Rule objects for modifying transfer behavior. ex: [CreditNote\Rule(["key" => "invoiceCreationMode", "value" => "scheduled"])]
        - templateReplacements [CreditNote\TemplateReplacements object or associative array, default null]: values that fill the placeholders of the contract template, keyed by camelCase placeholder name. Keys with a null value are not sent. ex: new CreditNote\TemplateReplacements(["guarantorName" => "Jon Snow", "guarantorTaxId" => "012.345.678-90"])

    ## Attributes (return-only):
        - id [string]: unique id returned when the CreditNote is created. ex: "5656565656565656"
        - documentId [string]: ID of the signed document to execute this CreditNote. ex: "4545454545454545"
        - status [string]: current status of the CreditNote. ex: "created"
        - transactionIds [array of strings]: ledger transaction ids linked to this CreditNote. ex: ["19827356981273"]
        - workspaceId [string]: ID of the Workspace that generated this CreditNote. ex: "4545454545454545"
        - debtorWorkspaceId [string]: ID of the debtor's Workspace, when it differs from the Workspace that generated this CreditNote. ex: "4545454545454545"
        - taxAmount [float]: tax amount included in the CreditNote. ex: 100
        - nominalInterest [float]: yearly nominal interest rate of the creditote, in percentage. ex: 11.5
        - interest [float]: yearly effective interest rate of the credit note, in percentage. ex: 12.5
        - created [DateTime]: creation datetime for the CreditNote.
        - updated [DateTime]: latest update datetime for the CreditNote.
     */
    function __construct(array $params)
    {
        parent::__construct($params);

        $this-> templateId = Checks::checkParam($params, "templateId");
        $this-> name = Checks::checkParam($params, "name");
        $this-> taxId = Checks::checkParam($params, "taxId");
        $this-> nominalAmount = Checks::checkParam($params, "nominalAmount");
        $this-> scheduled = Checks::checkDateTime(Checks::checkParam($params, "scheduled"));
        $this-> invoices = Invoice::parseInvoices(Checks::checkParam($params, "invoices"));
        $this-> payment = Checks::checkParam($params, "payment");
        $this-> signers = CreditNote::parseSigners(Checks::checkParam($params, "signers"));
        $this-> externalId = Checks::checkParam($params, "externalId");
        $this-> streetLine1 = Checks::checkParam($params, "streetLine1");
        $this-> streetLine2 = Checks::checkParam($params, "streetLine2");
        $this-> district = Checks::checkParam($params, "district");
        $this-> city = Checks::checkParam($params, "city");
        $this-> stateCode = Checks::checkParam($params, "stateCode");
        $this-> zipCode = Checks::checkParam($params, "zipCode");
        $this-> paymentType = Checks::checkParam($params, "paymentType");
        $this-> rebateAmount = Checks::checkParam($params, "rebateAmount");
        $this-> tags = Checks::checkParam($params, "tags");
        $this-> expiration = Checks::checkParam($params, "expiration");
        $this-> rules = CreditNote::parseRules(Checks::checkParam($params, "rules"));
        if (array_key_exists("templateReplacements", $params) && is_null($params["templateReplacements"])) {
            unset($params["templateReplacements"]);
        }
        $this-> templateReplacements = CreditNote::parseTemplateReplacements(Checks::checkParam($params, "templateReplacements"));
        $this-> amount = Checks::checkParam($params, "amount");
        $this-> documentId = Checks::checkParam($params, "documentId");
        $this-> status = Checks::checkParam($params, "status");
        $this-> transactionIds = Checks::checkParam($params, "transactionIds");
        $this-> workspaceId = Checks::checkParam($params, "workspaceId");
        $this-> debtorWorkspaceId = Checks::checkParam($params, "debtorWorkspaceId");
        $this-> taxAmount = Checks::checkParam($params, "taxAmount");
        $this-> nominalInterest = Checks::checkParam($params, "nominalInterest");
        $this-> interest = Checks::checkParam($params, "interest");
        $this-> created = Checks::checkDateTime(Checks::checkParam($params, "created"));
        $this-> updated = Checks::checkDateTime(Checks::checkParam($params, "updated"));

        Checks::checkParams($params);

        list($this->payment, $this->paymentType) = self::parsePayment($this->payment, $this->paymentType);
    }

    public static function parseSigners($signers) {
        if (is_null($signers)) {
            return [];
        }
        $parsedSigners = [];
        foreach($signers as $signer) {
            if($signer instanceof CreditSigner) {
                array_push($parsedSigners, $signer);
                continue;
            }
            $parsedSigner = function ($array) {
                $signerMaker = function ($array) {
                    return new CreditSigner($array);
                };
                return API::fromApiJson($signerMaker, $array);
            };
            array_push($parsedSigners, $parsedSigner($signer));
        }    
        return $parsedSigners;
    }

    public static function parseRules($rules) {
        if (is_null($rules)) {
            return null;
        }
        $parsedRules = [];
        foreach($rules as $rule) {
            if($rule instanceof Rule) {
                array_push($parsedRules, $rule);
                continue;
            }
            $parsedRule = function ($array) {
                $ruleMaker = function ($array) {
                    return new Rule($array);
                };
                return API::fromApiJson($ruleMaker, $array);
            };
            array_push($parsedRules, $parsedRule($rule));
        }
        return $parsedRules;
    }

    public static function parseTemplateReplacements($templateReplacements) {
        if ($templateReplacements instanceof TemplateReplacements) {
            return CreditNote::hasValueToSend(get_object_vars($templateReplacements)) ? $templateReplacements : null;
        }
        if (is_array($templateReplacements)) {
            if ($templateReplacements && array_is_list($templateReplacements)) {
                throw new \Exception("templateReplacements must map placeholder names to values, got a list");
            }
            return CreditNote::hasValueToSend($templateReplacements) ? new TemplateReplacements($templateReplacements) : null;
        }
        if (is_null($templateReplacements)) {
            return null;
        }
        throw new \Exception("templateReplacements must be a CreditNote\\TemplateReplacements, an array or null, got " . gettype($templateReplacements));
    }

    // The API rejects an empty map and the core drops null values, so a map with nothing to send is the same as none.
    private static function hasValueToSend($values) {
        foreach ($values as $value) {
            if (is_array($value) ? CreditNote::hasValueToSend($value) : !is_null($value)) {
                return true;
            }
        }
        return false;
    }

    private static function parsePayment($payment, $paymentType)
    {
        if($payment instanceof CreditNote\Transfer)
            return [$payment, "transfer"];

        if(!is_array($payment))
            throw new \Exception("Payment must either be 
                a Transfer
                or an array.");

        $makerOptions = [
            "transfer" => function ($array) {
                return new CreditNote\Transfer($array);
            },
        ];

        if (isset($makerOptions[$paymentType]))
            $payment = API::fromApiJson($makerOptions[$paymentType], $payment);

        return [$payment, $paymentType];
    }

    /**
    # Create CreditNotes

    Send an array of Credit Note objects for creation in the Stark Infra API. You can create up to 100 CreditNotes in a single call. Provide either nominalAmount (pre-tax) or amount (net disbursed value) — the other value, plus taxAmount and the interest rates, is computed from the invoice schedule.

    ## Parameters (required):
        - notes [array of CreditNote objects]: array of Credit Note objects to be created in the API

    ## Parameters (optional):
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call

    ## Return:
        - array of Credit Note objects with updated attributes
     */
    public static function create($notes, $user = null)
    {
        return Rest::post($user, CreditNote::resource(), $notes);
    }

    /**
    # Retrieve a specific Credit Note

    Receive a single CreditNote object previously created in the Stark Infra API by passing its id

    ## Parameters (required):
        - id [string]: object unique id. ex: "5656565656565656"

    ## Parameters (optional):
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call

    ## Return:
        - CreditNote object with updated attributes
     */
    public static function get($id, $user = null)
    {
        return Rest::getId($user, CreditNote::resource(), $id);
    }

    /**
    # Retrieve CreditNotes

    Receive an enumerator of CreditNote objects previously created in the Stark Infra API.
    Use this function instead of page if you want to stream the objects without worrying about cursors and pagination.

    ## Parameters (optional):
        - limit [integer, default null]: maximum number of objects to be retrieved. Unlimited if null. ex: 35
        - after [Date or string, default null] date filter for objects created only after specified date. ex: "2020-04-03"
        - before [Date or string, default null] date filter for objects created only before specified date. ex: "2020-04-03"
        - status [string, default null]: filter for status of retrieved objects. ex: "canceled", "created", "expired", "failed", "processing", "signed", "success"
        - tags [array of strings, default null]: tags to filter retrieved objects. ex: ["tony", "stark"]
        - ids [array of strings, default null]: array of ids to filter retrieved objects. ex: ["5656565656565656", "4545454545454545"]
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call

    ## Return:
        - enumerator of Credit Note objects with updated attributes
     */
    public static function query($options = [], $user = null)
    {
        $options["after"] = new StarkDate(Checks::checkParam($options, "after"));
        $options["before"] = new StarkDate(Checks::checkParam($options, "before"));
        
        return Rest::getList($user, CreditNote::resource(), $options);
    }

    /**
    # Retrieve paged Credit Notes

    Receive a list of up to 100 Credit Note objects previously created in the Stark Infra API and the cursor to the next page.
    Use this function instead of query if you want to manually page your requests.

    ## Parameters (optional):
        - cursor [string, default null]: cursor returned on the previous page function call
        - limit [integer, default 100]: maximum number of objects to be retrieved. It must be an integer between 1 and 100. ex: 50
        - after [Date or string, default null] date filter for objects created only after specified date. ex: "2020-04-03"
        - before [Date or string, default null] date filter for objects created only before specified date. ex: "2020-04-03"
        - status [string, default null]: filter for status of retrieved objects. ex: "canceled", "created", "expired", "failed", "processing", "signed", "success"
        - tags [array of strings, default null]: tags to filter retrieved objects. ex: ["tony", "stark"]
        - ids [array of strings, default null]: list of ids to filter retrieved objects. ex: ["5656565656565656", "4545454545454545"]
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was set before function call
    
    ## Return:
        - list of Credit Note objects with updated attributes
        - cursor to retrieve the next page of CreditNote objects
     */
    public static function page($options = [], $user = null)
    {
        $options["after"] = new StarkDate(Checks::checkParam($options, "after"));
        $options["before"] = new StarkDate(Checks::checkParam($options, "before"));

        return Rest::getPage($user, CreditNote::resource(), $options);
    }

    /**
    # Cancel a CreditNote entity

    Cancel a CreditNote entity previously created in the Stark Infra API. Only notes with status "created", "signed" or "processing" are actually canceled (which also cancels the signing document); notes already "success", "failed", "expired" or "canceled" are returned unchanged.

    ## Parameters (required):
        - id [string]: Credit Note unique id. ex: "5656565656565656"
    
    ## Parameters (optional):
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call
    
    ## Return:
        - canceled CreditNote object
     */
    public static function cancel($id, $user = null)
    {
        return Rest::deleteId($user, CreditNote::resource(), $id);
    }

    /**
    # Retrieve CCB disbursement pdf

    Receive a CCB disbursement pdf file.

    ## Parameters (required):
        - id [string]: object unique id. ex: "5656565656565656"

    ## Parameters (optional):
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call

    ## Return:
        - CreditNote pdf file
     */
    public static function pdf($id, $user = null)
    {
        return Rest::getContent($user, CreditNote::resource(), $id, "pdf");
    }

    /**
    # Retrieve CCB disbursement payment pdf

    Receive a CCB disbursement payment pdf file.

    ## Parameters (required):
        - id [string]: object unique id. ex: "5656565656565656"

    ## Parameters (optional):
        - user [Organization/Project object, default null]: Organization or Project object. Not necessary if StarkInfra\Settings::setUser() was used before function call

    ## Return:
        - CreditNote payment pdf file
     */
    public static function payment($id, $user = null)
    {
        return Rest::getContent($user, CreditNote::resource(), $id, "payment/pdf");
    }

    private static function resource()
    {
        $note = function ($array) {
            return new CreditNote($array);
        };
        return [
            "name" => "CreditNote",
            "maker" => $note,
        ];
    }
}
