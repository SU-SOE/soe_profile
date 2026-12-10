<?php

declare(strict_types=1);

namespace Drupal\soe_paragraphs\Plugin\paragraphs\Behavior;

use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Extension\ThemeHandlerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\paragraphs\ParagraphInterface;
use Drupal\stanford_paragraph_card\Plugin\paragraphs\Behavior\CardBehavior;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Adds the SOE Basic red button to the existing Card behavior.
 */
class SoeCardBehavior extends CardBehavior {

  /**
   * {@inheritdoc}
   */
  final public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    EntityFieldManagerInterface $entity_field_manager,
    protected ThemeHandlerInterface $themeHandler,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $entity_field_manager);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_field.manager'),
      $container->get('theme_handler'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function buildBehaviorForm(ParagraphInterface $paragraph, array &$form, FormStateInterface $form_state): array {
    $element = parent::buildBehaviorForm($paragraph, $form, $form_state);

    // Editors may be using the admin theme while the site uses SOE Basic.
    $default_theme = $this->themeHandler->getDefault();
    $uses_soe_basic = $default_theme === 'soe_basic' || isset($this->themeHandler->listInfo()[$default_theme]->base_themes['soe_basic']);
    if ($uses_soe_basic || $element['link_style']['#default_value'] === 'red_button') {
      $element['link_style']['#options']['red_button'] = $this->t('Red Button');
    }

    return $element;
  }

}
