<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/helpers.php';

final class HelperTest extends TestCase
{
    public function testNormalizeUserExtractAllFields(): void {
      $item = [
        'id' => 1,
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'city' => 'New York'
      ];

      $out = jut_normalize_user($item);
      $this-> assertSame (1, $out['id']);
      $this-> assertSame ('John Doe', $out['name']);
      $this-> assertSame ('john.doe@example.com', $out['email']);
      $this-> assertSame ('New York', $out['city']);
    }

    public function testNormalizeUserHandlesMissingFields(): void {
      $out = jut_normalize_user([]);
      $this-> assertArrayHasKey ('id', $out['id']);
      $this-> assertArrayHasKey ('name', $out['name']);
      $this-> assertArrayHasKey ('email', $out['email']);
      $this-> assertArrayHasKey ('city', $out['city']);
    }
  }
?>

