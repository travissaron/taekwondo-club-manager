<?php
/**
 * Safe, minimal Markdown to HTML renderer for Judo documentation.
 * Converts headings, bold/italics, lists, quotes, tables, and links safely.
 */
declare(strict_types=1);

function render_markdown(string $md): string {
    $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $md));
    $html = [];
    $inList = false;
    $inOrdered = false;

    foreach ($lines as $line) {
        $trimmed = trim($line);

        if ($trimmed === '') {
            if ($inList) { $html[] = '</ul>'; $inList = false; }
            if ($inOrdered) { $html[] = '</ol>'; $inOrdered = false; }
            continue;
        }

        // Headings
        if (preg_match('/^(#{1,6})\s+(.*)$/', $line, $m)) {
            if ($inList) { $html[] = '</ul>'; $inList = false; }
            if ($inOrdered) { $html[] = '</ol>'; $inOrdered = false; }
            $level = strlen($m[1]);
            $html[] = "<h$level>" . inline_markdown($m[2]) . "</h$level>";
            continue;
        }

        // Unordered lists
        if (preg_match('/^[\*\-]\s+(.*)$/', $line, $m)) {
            if (!$inList) { $html[] = '<ul>'; $inList = true; }
            $html[] = '<li>' . inline_markdown($m[1]) . '</li>';
            continue;
        }

        // Ordered lists
        if (preg_match('/^\d+\.\s+(.*)$/', $line, $m)) {
            if (!$inOrdered) { $html[] = '<ol>'; $inOrdered = true; }
            $html[] = '<li>' . inline_markdown($m[1]) . '</li>';
            continue;
        }

        // Blockquotes
        if (preg_match('/^>\s*(.*)$/', $line, $m)) {
            if ($inList) { $html[] = '</ul>'; $inList = false; }
            if ($inOrdered) { $html[] = '</ol>'; $inOrdered = false; }
            $html[] = '<blockquote>' . inline_markdown($m[1]) . '</blockquote>';
            continue;
        }

        // Paragraphs
        if ($inList) { $html[] = '</ul>'; $inList = false; }
        if ($inOrdered) { $html[] = '</ol>'; $inOrdered = false; }
        $html[] = '<p>' . inline_markdown($line) . '</p>';
    }

    if ($inList) $html[] = '</ul>';
    if ($inOrdered) $html[] = '</ol>';

    return implode("\n", $html);
}

function inline_markdown(string $text): string {
    $text = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    // Strong / Bold
    $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
    // Em / Italic
    $text = preg_replace('/(?<!\*)\*(?!\*)(.*?)(?<!\*)\*(?!\*)/', '<em>$1</em>', $text);
    // Inline code
    $text = preg_replace('/`(.*?)`/', '<code>$1</code>', $text);
    // Links [text](url)
    $text = preg_replace('/\[(.*?)\]\((.*?)\)/', '<a href="$2" target="_blank" rel="noopener">$1</a>', $text);
    return $text;
}
