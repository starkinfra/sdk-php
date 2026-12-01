<?php

namespace StarkInfra\CreditNote;
use StarkCore\Utils\SubResource;


#[\AllowDynamicProperties]
class TemplateReplacements extends SubResource
{

    /**
    # CreditNote\TemplateReplacements object

    The CreditNote\TemplateReplacements object carries the values that fill the placeholders of the contract template
    of a CreditNote. Its keys are free: they depend on the template and are sent as written.

    ## Parameters (optional):
        - params [associative array]: placeholder name and its value.
            ex: new TemplateReplacements(["guarantorName" => "Jon Snow", "guarantorTaxId" => "012.345.678-90"])
    */
    function __construct(array $params = [])
    {
        foreach ($params as $key => $value) {
            $this->$key = $value;
        }
    }
}
