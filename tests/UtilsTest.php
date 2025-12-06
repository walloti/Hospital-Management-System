<?php
use PHPUnit\Framework\TestCase;
use HMS\Utils;

final class UtilsTest extends TestCase
{
    public function testSanitizeOutputEscapesHtml()
    {
        $raw = '<script>alert("x")</script>';
        $expected = '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;';
        $this->assertSame($expected, Utils::sanitizeOutput($raw));
    }

    public function testGenerateSafeFilenameKeepsExtensionAndIsSafe()
    {
        $orig = 'photo.JPG';
        $filename = Utils::generateSafeFilename($orig);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{16}\.JPG$/i', $filename);
    }
}