<?php

declare(strict_types=1);

namespace Drupal\osu_icon_field\Hook;

use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hooks for the OSU Icon module.
 */
class OsuIconFieldHooks {

  public function __construct() {}

  /**
   * Implements hook_page_attachments().
   */
  #[Hook('page_attachments')]
  public function attacheLibraries(array &$page): void {
    // Attach library osu-iconpicker.
    $page['#attached']['library'][] = 'osu_icon_field/osu-icon';
  }

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(): array {
    return [
      'osu_icon_field_formatter' => [
        'variables' => ['icon' => NULL, 'size' => NULL],
        'template' => 'osu-icon-formatter',
      ],
    ];
  }

}
