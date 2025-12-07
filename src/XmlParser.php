<?php
class SimpleXmlParser {
    public function parseSimple($xml) {
        libxml_use_internal_errors(true);
        $xmlObj = simplexml_load_string($xml);
        if ($xmlObj === false) {
            throw new Exception("Invalid XML");
        }
        return json_decode(json_encode($xmlObj), true);
    }
}