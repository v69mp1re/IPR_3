<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/XmlParser.php';

class XmlParserTest extends TestCase
{
    private $parser;
    
    protected function setUp(): void
    {
        $this->parser = new SimpleXmlParser();
    }
    
    public function testParseSimpleXml(): void
    {
        $xmlString = "<root><name>Test</name><value>123</value></root>";
        $result = $this->parser->parseSimple($xmlString);
        
        $this->assertIsArray($result);
        $this->assertEquals("Test", $result["name"]);
        $this->assertEquals("123", $result["value"]);
    }
    
    public function testParseEmptyXml(): void
    {
        $xmlString = "<root></root>";
        $result = $this->parser->parseSimple($xmlString);
        
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }
    
    public function testParseInvalidXml(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Invalid XML");
        
        $invalidXml = "<root><unclosed>";
        $this->parser->parseSimple($invalidXml);
    }
    
    public function testParseNestedXml(): void
    {
        $xmlString = "<root><person><name>John</name><age>30</age></person></root>";
        $result = $this->parser->parseSimple($xmlString);
        
        $this->assertIsArray($result);
        $this->assertIsArray($result["person"]);
        $this->assertEquals("John", $result["person"]["name"]);
        $this->assertEquals("30", $result["person"]["age"]);
    }
}
