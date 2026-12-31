<?php

namespace Tests\Feature;

use App\Support\RichText;
use Tests\TestCase;

class RichTextTest extends TestCase
{
    public function test_incoming_keeps_allowed_formatting_and_drops_script_text(): void
    {
        $html = RichText::incoming('<p>Hello <strong>world</strong><script>alert(1)</script></p>');

        $this->assertSame('<p>Hello <strong>world</strong></p>', $html);
    }

    public function test_incoming_treats_an_empty_editor_as_blank(): void
    {
        $this->assertSame('', RichText::incoming('<p><br></p>'));
    }

    public function test_incoming_drops_the_editor_cursor_marker(): void
    {
        $html = RichText::incoming("<p><strong>\u{FEFF}Bold</strong></p>");

        $this->assertSame('<p><strong>Bold</strong></p>', $html);
    }

    public function test_html_keeps_line_breaks_in_plain_text(): void
    {
        $this->assertSame("Line one<br>\nLine two", RichText::html("Line one\nLine two"));
    }

    public function test_html_escapes_plain_text_markup(): void
    {
        $html = RichText::html('<script>alert(1)</script>');

        $this->assertSame('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
    }

    public function test_incoming_drops_unsafe_links(): void
    {
        $html = RichText::incoming('<p><a href="javascript:alert(1)">x</a> <a href="https://example.com">ok</a></p>');

        $this->assertSame('<p><a>x</a> <a href="https://example.com" rel="noreferrer">ok</a></p>', $html);
    }
}
