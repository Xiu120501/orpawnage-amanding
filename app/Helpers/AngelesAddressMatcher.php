<?php

namespace App\Helpers;

class AngelesAddressMatcher
{
  /**
   * List of barangays in Angeles City, Pampanga
   */
  private static $angelesBarangays = [
    'agapito del rosario',
    'amsic',
    'anunas',
    'balibago',
    'capaya',
    'claro m. recto',
    'claro m recto',
    'cuayan',
    'cutcut',
    'cutud',
    'lourdes north west',
    'lourdes northwest',
    'lourdes north',
    'lourdes sur east',
    'lourdes sur',
    'malabanias',
    'margot',
    'marisol',
    'mining',
    'ninoy aquino',
    'pampang',
    'pandan',
    'pulung maragul',
    'pulung cacutud',
    'pulungbulu',
    'pulung bulu',
    'salapungan',
    'san jose',
    'san nicolas',
    'santa teresita',
    'santa trinidad',
    'santo cristo',
    'santo domingo',
    'santo rosario',
    'sapalibutad',
    'sapangbato',
    'sapang bato',
    'tabun',
    'virgen delos remedios',
    'virgen de los remedios'
  ];

  /**
   * City name variations for Angeles City
   */
  private static $cityVariations = [
    'angeles',
    'angeles city',
    'ac',
    'a.c',
    'a.c.',
    'a c',
    'angeles, pampanga',
    'angeles city, pampanga',
    'city of angeles',
    'angeles pampanga'
  ];

  /**
   * Province variations for Pampanga
   */
  private static $provinceVariations = [
    'pampanga',
    'pamp',
    'pamp.',
    'pampa'
  ];

  /**
   * Common landmarks and areas in Angeles City
   */
  private static $angelesLandmarks = [
    'walking street',
    'fields avenue',
    'fields ave',
    'fields',
    'clark',
    'clarkfield',
    'clark field',
    'scaf',
    'clark freeport',
    'marquee mall',
    'sm city clark',
    'sm clark',
    'nepo mall',
    'nepo',
    'holy rosary parish',
    'angeles university foundation',
    'auf',
    'holy family academy',
    'angeles city hall',
    'city hall angeles',
    'main gate clark',
    'friendship gate',
    'dau',
    'mabalacat angeles',
    'friendship highway',
    'macarthur highway angeles'
  ];

  /**
   * Common misspellings for "Angeles"
   */
  private static $angelesSpellingVariations = [
    'angeles',
    'angel3s',
    'angele5',
    'angelos',
    'angelis',
    'angilies',
    'angiles',
    'anjeles',
    'angelas',
    'angelez'
  ];

  /**
   * Check if an address is within Angeles City
   * 
   * @param string $address
   * @return bool
   */
  public static function isAngelesCity(string $address): bool
  {
    if (empty($address)) {
      return false;
    }

    // Normalize the address
    $normalizedAddress = self::normalizeAddress($address);

    // Check for city variations (with fuzzy matching)
    if (self::containsCityName($normalizedAddress)) {
      return true;
    }

    // Check for barangay names (with fuzzy matching)
    if (self::containsBarangay($normalizedAddress)) {
      return true;
    }

    // Check for province + city combination
    if (self::containsProvinceAndCityIndicators($normalizedAddress)) {
      return true;
    }

    // Check for common landmarks/areas in Angeles
    if (self::containsAngelesLandmark($normalizedAddress)) {
      return true;
    }

    return false;
  }

  /**
   * Normalize address for matching
   * 
   * @param string $address
   * @return string
   */
  private static function normalizeAddress(string $address): string
  {
    // Convert to lowercase
    $normalized = strtolower($address);

    // Remove extra spaces
    $normalized = preg_replace('/\s+/', ' ', $normalized);

    // Remove common punctuation but keep periods for abbreviations
    $normalized = str_replace([',', ';', ':', '(', ')', '[', ']', '{', '}'], ' ', $normalized);

    // Normalize common abbreviations
    $normalized = str_replace(['brgy.', 'brgy', 'barangay'], 'barangay ', $normalized);
    $normalized = str_replace(['st.', 'str.', 'street'], 'street ', $normalized);

    return trim($normalized);
  }

  /**
   * Create space-insensitive version of text for matching
   * Removes all spaces to match compound words regardless of spacing
   * 
   * @param string $text
   * @return string
   */
  private static function removeSpaces(string $text): string
  {
    return str_replace([' ', '-', '_'], '', strtolower($text));
  }

  /**
   * Check if address contains city name variations
   * 
   * @param string $normalizedAddress
   * @return bool
   */
  private static function containsCityName(string $normalizedAddress): bool
  {
    // Check exact matches first
    foreach (self::$cityVariations as $variation) {
      // Use word boundary matching to avoid false positives
      if (preg_match('/\b' . preg_quote($variation, '/') . '\b/i', $normalizedAddress)) {
        return true;
      }
    }

    // Check for common misspellings
    foreach (self::$angelesSpellingVariations as $spelling) {
      if (preg_match('/\b' . preg_quote($spelling, '/') . '\b/i', $normalizedAddress)) {
        return true;
      }
    }

    // Fuzzy match for "angeles" allowing 1-2 character differences
    if (self::fuzzyMatchAngeles($normalizedAddress)) {
      return true;
    }

    return false;
  }

  /**
   * Check if address contains Angeles City barangay names
   * 
   * @param string $normalizedAddress
   * @return bool
   */
  private static function containsBarangay(string $normalizedAddress): bool
  {
    // Create space-removed version for compound word matching
    $noSpaceAddress = self::removeSpaces($normalizedAddress);

    foreach (self::$angelesBarangays as $barangay) {
      // 1. Match barangay name with word boundaries (exact match with spaces)
      if (preg_match('/\b' . preg_quote($barangay, '/') . '\b/i', $normalizedAddress)) {
        return true;
      }

      // 2. Match space-insensitive version for compound words
      // e.g., "pulungbulu" matches "pulung bulu"
      $noSpaceBarangay = self::removeSpaces($barangay);
      if (strpos($noSpaceAddress, $noSpaceBarangay) !== false) {
        return true;
      }

      // 3. Match with common spacing variations
      // e.g., "pulung-bulu", "pulungbulu", "pulung bulu"
      $barangayVariations = [
        str_replace(' ', '', $barangay),      // pulungbulu
        str_replace(' ', '-', $barangay),     // pulung-bulu
        str_replace(' ', '_', $barangay),     // pulung_bulu
      ];

      foreach ($barangayVariations as $variation) {
        if (preg_match('/\b' . preg_quote($variation, '/') . '\b/i', $normalizedAddress)) {
          return true;
        }
      }

      // 4. Partial match for incomplete barangay names (minimum 5 characters)
      // e.g., "pulung" matches "pulung bulu", "baliba" matches "balibago"
      if (strlen($barangay) >= 5) {
        // Check if address contains the beginning of the barangay name
        if (self::partialMatchBarangay($barangay, $normalizedAddress)) {
          return true;
        }
        // Also check without spaces
        if (strlen($noSpaceBarangay) >= 5 && self::partialMatchBarangay($noSpaceBarangay, $noSpaceAddress)) {
          return true;
        }
      }

      // 5. Fuzzy match for common misspellings (allow 1-2 char difference for longer names)
      if (strlen($barangay) > 6) {
        // Check both spaced and non-spaced versions
        if (self::fuzzyMatch($barangay, $normalizedAddress, 2)) {
          return true;
        }
        if (strlen($noSpaceBarangay) > 6 && self::fuzzyMatch($noSpaceBarangay, $noSpaceAddress, 2)) {
          return true;
        }
      }
    }

    return false;
  }

  /**
   * Check if address contains both province and city indicators
   * 
   * @param string $normalizedAddress
   * @return bool
   */
  private static function containsProvinceAndCityIndicators(string $normalizedAddress): bool
  {
    $hasProvince = false;
    $hasAngeles = false;

    // Check for province
    foreach (self::$provinceVariations as $province) {
      if (preg_match('/\b' . preg_quote($province, '/') . '\b/i', $normalizedAddress)) {
        $hasProvince = true;
        break;
      }
    }

    // Check for Angeles (without "city" necessarily)
    if (preg_match('/\bangeles\b/i', $normalizedAddress)) {
      $hasAngeles = true;
    } elseif (self::fuzzyMatchAngeles($normalizedAddress)) {
      $hasAngeles = true;
    }

    return $hasProvince && $hasAngeles;
  }

  /**
   * Check if address contains Angeles City landmarks
   * 
   * @param string $normalizedAddress
   * @return bool
   */
  private static function containsAngelesLandmark(string $normalizedAddress): bool
  {
    foreach (self::$angelesLandmarks as $landmark) {
      if (stripos($normalizedAddress, $landmark) !== false) {
        return true;
      }
    }

    return false;
  }

  /**
   * Fuzzy match for "Angeles" allowing minor typos
   * 
   * @param string $text
   * @return bool
   */
  private static function fuzzyMatchAngeles(string $text): bool
  {
    // Extract words from text
    $words = preg_split('/\s+/', $text);

    foreach ($words as $word) {
      // Only check words that are similar in length to "angeles" (7 chars)
      if (strlen($word) >= 6 && strlen($word) <= 9) {
        $distance = levenshtein(strtolower($word), 'angeles');
        // Allow up to 2 character differences
        if ($distance <= 2) {
          return true;
        }
      }
    }

    return false;
  }

  /**
   * Generic fuzzy matching with Levenshtein distance
   * 
   * @param string $needle
   * @param string $haystack
   * @param int $maxDistance
   * @return bool
   */
  private static function fuzzyMatch(string $needle, string $haystack, int $maxDistance = 2): bool
  {
    $words = preg_split('/\s+/', $haystack);

    foreach ($words as $word) {
      // Only check words with similar length
      $lengthDiff = abs(strlen($word) - strlen($needle));
      if ($lengthDiff <= $maxDistance) {
        $distance = levenshtein(strtolower($word), strtolower($needle));
        if ($distance <= $maxDistance) {
          return true;
        }
      }
    }

    return false;
  }

  /**
   * Partial match for incomplete barangay names
   * Matches if the address contains a significant portion of the barangay name
   * 
   * @param string $barangay
   * @param string $address
   * @return bool
   */
  private static function partialMatchBarangay(string $barangay, string $address): bool
  {
    $barangayLength = strlen($barangay);

    // For compound barangays, check individual words too
    $barangayWords = explode(' ', $barangay);

    // Check each word in the barangay name
    foreach ($barangayWords as $word) {
      // Skip very short words (like "de", "los", etc.)
      if (strlen($word) < 4) {
        continue;
      }

      // If any significant word from barangay is found, it's a match
      if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $address)) {
        // But we need more context - check if Pampanga or Angeles is also mentioned
        if (
          stripos($address, 'pampanga') !== false ||
          stripos($address, 'pampa') !== false ||
          stripos($address, 'angeles') !== false ||
          stripos($address, 'ac') !== false
        ) {
          return true;
        }
      }
    }

    // For shorter barangays, match if at least 70% of the name is present
    $minMatchLength = max(5, (int)($barangayLength * 0.7));

    // Extract words from address
    $addressWords = preg_split('/\s+/', $address);

    foreach ($addressWords as $word) {
      // Skip very short words
      if (strlen($word) < 5) {
        continue;
      }

      // Check if word starts with barangay name (or vice versa)
      if (stripos($word, substr($barangay, 0, $minMatchLength)) === 0) {
        return true;
      }

      if (stripos($barangay, substr($word, 0, min(strlen($word), $minMatchLength))) === 0) {
        return true;
      }
    }

    return false;
  }

  /**
   * Get priority score for an address (higher = more priority)
   * 
   * @param string $address
   * @return int
   */
  public static function getPriorityScore(string $address): int
  {
    $score = 0;
    $normalizedAddress = self::normalizeAddress($address);

    // Explicit city name match (highest priority)
    if (self::containsCityName($normalizedAddress)) {
      $score += 100;
    }

    // Barangay match (high priority)
    if (self::containsBarangay($normalizedAddress)) {
      $score += 50;
    }

    // Province + Angeles combination
    if (self::containsProvinceAndCityIndicators($normalizedAddress)) {
      $score += 75;
    }

    // Landmark match (medium priority - useful when barangay omitted)
    if (self::containsAngelesLandmark($normalizedAddress)) {
      $score += 60;
    }

    return $score;
  }

  /**
   * Sort applications by priority (Angeles City residents first)
   * 
   * @param \Illuminate\Support\Collection $applications
   * @return \Illuminate\Support\Collection
   */
  public static function sortByPriority($applications)
  {
    return $applications->sortByDesc(function ($app) {
      $priorityScore = self::getPriorityScore($app->address);
      $dateScore = $app->status === 'confirmed' ? $app->updated_at->timestamp : 0;

      // Return array: [priority_score, date_timestamp]
      // Higher scores come first
      return [$priorityScore, $dateScore];
    });
  }
}
