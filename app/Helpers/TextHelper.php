<?php

namespace App\Helpers;

class TextHelper
{
  public static function formatText($text)
  {
    if (!$text) return '';

    // Check if content is already HTML (contains HTML tags)
    if (preg_match('/<\w+[^>]*>/', $text)) {
      // Already HTML - just add proper classes
      return self::addClassesToHTML($text);
    }

    // Otherwise, convert markdown to HTML
    $html = $text;

    // Convert headings
    $html = preg_replace('/^# (.+)$/m', '<h3 class="text-lg font-bold text-gray-900 mb-2 mt-4">$1</h3>', $html);
    $html = preg_replace('/^## (.+)$/m', '<h4 class="text-base font-bold text-gray-900 mb-2 mt-3">$1</h4>', $html);

    // Convert bold
    $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong class="font-bold text-gray-900">$1</strong>', $html);

    // Convert italic (but not bold)
    $html = preg_replace('/(?<!\*)\*([^*]+?)\*(?!\*)/s', '<em class="italic text-gray-800">$1</em>', $html);

    // Convert bullet lists
    $html = preg_replace('/^• (.+)$/m', '<li class="ml-4">$1</li>', $html);

    // Wrap consecutive list items in ul tags
    $html = preg_replace_callback(
      '/(?:<li class="ml-4">.*?<\/li>\n?)+/s',
      function ($matches) {
        return '<ul class="list-disc list-inside space-y-1 my-2">' . $matches[0] . '</ul>';
      },
      $html
    );

    // Convert numbered lists
    $html = preg_replace('/^\d+\. (.+)$/m', '<li class="ml-4">$1</li>', $html);

    // Wrap numbered list items
    $html = preg_replace_callback(
      '/(?:<li class="ml-4">.*?<\/li>\n?)+/s',
      function ($matches) {
        if (strpos($matches[0], '<ul') === false) {
          return '<ol class="list-decimal list-inside space-y-1 my-2">' . $matches[0] . '</ol>';
        }
        return $matches[0];
      },
      $html
    );

    // Convert dividers
    $html = preg_replace('/^---$/m', '<hr class="my-4 border-gray-300" />', $html);

    // Convert line breaks
    $html = nl2br($html);

    return $html;
  }

  /**
   * Add proper classes to existing HTML elements
   */
  protected static function addClassesToHTML($html)
  {
    // Add classes to h3
    $html = preg_replace('/<h3(?![^>]*class)/', '<h3 class="text-lg font-bold text-gray-900 mb-2 mt-4"', $html);
    $html = preg_replace('/<h3\s+class="([^"]*)"/', '<h3 class="$1 text-lg font-bold text-gray-900 mb-2 mt-4"', $html);

    // Add classes to h4
    $html = preg_replace('/<h4(?![^>]*class)/', '<h4 class="text-base font-bold text-gray-900 mb-2 mt-3"', $html);

    // Add classes to strong
    $html = preg_replace('/<strong(?![^>]*class)/', '<strong class="font-bold text-gray-900"', $html);

    // Add classes to em
    $html = preg_replace('/<em(?![^>]*class)/', '<em class="italic text-gray-800"', $html);

    // Add classes to ul
    $html = preg_replace('/<ul(?![^>]*class)/', '<ul class="list-disc list-inside space-y-1 my-2"', $html);

    // Add classes to ol
    $html = preg_replace('/<ol(?![^>]*class)/', '<ol class="list-decimal list-inside space-y-1 my-2"', $html);

    // Add classes to hr
    $html = preg_replace('/<hr(?![^>]*class)/', '<hr class="my-4 border-gray-300"', $html);

    return $html;
  }

  /**
   * Convert HTML to plain text for emails
   */
  public static function htmlToPlainText($html)
  {
    if (!$html) return '';

    // Remove style and script tags
    $text = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
    $text = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $text);

    // Convert headings to markdown-style
    $text = preg_replace('/<h3[^>]*>(.*?)<\/h3>/is', "\n# $1\n", $text);
    $text = preg_replace('/<h4[^>]*>(.*?)<\/h4>/is', "\n## $1\n", $text);

    // Convert bold
    $text = preg_replace('/<(strong|b)[^>]*>(.*?)<\/\1>/is', '**$2**', $text);

    // Convert italic
    $text = preg_replace('/<(em|i)[^>]*>(.*?)<\/\1>/is', '*$2*', $text);

    // Convert lists
    $text = preg_replace('/<ul[^>]*>(.*?)<\/ul>/is', "$1\n", $text);
    $text = preg_replace('/<ol[^>]*>(.*?)<\/ol>/is', "$1\n", $text);
    $text = preg_replace('/<li[^>]*>(.*?)<\/li>/is', "• $1\n", $text);

    // Convert line breaks
    $text = preg_replace('/<br\s*\/?>/i', "\n", $text);

    // Convert horizontal rules
    $text = preg_replace('/<hr[^>]*>/i', "\n---\n", $text);

    // Remove all remaining HTML tags
    $text = strip_tags($text);

    // Clean up extra whitespace
    $text = preg_replace('/\n{3,}/', "\n\n", $text);
    $text = trim($text);

    return $text;
  }
}
