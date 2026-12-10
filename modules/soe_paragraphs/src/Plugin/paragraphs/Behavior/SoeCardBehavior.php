<?php

declare(strict_types=1);

namespace Drupal\soe_paragraphs\Plugin\paragraphs\Behavior;

use Drupal\Core\Form\FormStateInterface;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\stanford_paragraph_card\Plugin\paragraphs\Behavior\CardBehavior;

/**
 * Adds the SOE Basic red button to the existing Card behavior.
 */
class SoeCardBehavior extends CardBehavior {

  /**
   * {@inheritdoc}
   */
  public function buildBehaviorForm(ParagraphInterface $paragraph, array &$form, FormStateInterface $form_state): array {
    $element = parent::buildBehaviorForm($paragraph, $form, $form_state);

    // Editors may be using the admin theme while the site uses SOE Basic.
    $theme_handler = \Drupal::service('theme_handler');
    $default_theme = $theme_handler->getDefault();
    $uses_soe_basic = $default_theme === 'soe_basic' || isset($theme_handler->listInfo()[$default_theme]->base_themes['soe_basic']);
    if ($uses_soe_basic || $element['link_style']['#default_value'] === 'red_button') {
      $element['link_style']['#options']['red_button'] = $this->t('Red Button');
    }

    return $element;
  }

}
