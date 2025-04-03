<?php

namespace Drupal\override_node_options;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Entity\BundlePermissionHandlerTrait;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\node\Entity\NodeType;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides dynamic override permissions for nodes of different types.
 */
class NodePermissions implements ContainerInjectionInterface {

  use BundlePermissionHandlerTrait;
  use StringTranslationTrait;

  /**
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   *   The config factory service.
   */
  protected $configFactory;

  /**
   * NodePermissions constructor.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory service.
   */
  public function __construct(ConfigFactoryInterface $config_factory) {
    $this->configFactory = $config_factory;
  }

  /**
   * Returns an array of additional permissions.
   *
   * @return array
   *   An array of permissions.
   */
  public function nodeTypePermissions() {
    $permissions = [];

    if ($this->configFactory->get('override_node_options.settings')->get('general_permissions')) {
      $this->addGeneralPermissions($permissions);
    }

    if ($this->configFactory->get('override_node_options.settings')->get('specific_permissions')) {
      $specific_permission = $this->generatePermissions(NodeType::loadMultiple(), [$this, 'addSpecificPermissions']);
    }

    return array_merge($permissions, $specific_permission);
  }

  /**
   * Add general permissions.
   *
   * @param array $permissions
   *   The permissions array, passed by reference.
   */
  private function addGeneralPermissions(array &$permissions) {
    $permissions['override all published option'] = [
      'title' => $this->t('Override all published options.'),
    ];

    $permissions['override all promote to front page option'] = [
      'title' => $this->t('Override all promote to front page options.'),
    ];

    $permissions['override all sticky option'] = [
      'title' => $this->t('Override all sticky options.'),
    ];

    $permissions['override all revision option'] = [
      'title' => $this->t('Override all revision option.'),
    ];

    $permissions['enter all revision log entry'] = [
      'title' => $this->t('Enter revision log entries for all node types.'),
    ];

    $permissions['override all authored by option'] = [
      'title' => $this->t('Override all authored by option.'),
    ];

    $permissions['override all authored on option'] = [
      'title' => $this->t('Override all authored on option.'),
    ];
  }

  /**
   * Returns a list of node type specific permissions.
   *
   * @param \Drupal\node\Entity\NodeType $node_type
   *   The node type.
   *
   * @return array
   *   An associative array of permission names and descriptions.
   */
  private function addSpecificPermissions(NodeType $node_type) {
    $type = $node_type->id();
    $label = $node_type->label();

    return [
      "override $type published option" => [
        'title' => $this->t("Override %name published option.", ["%name" => $label]),
      ],
      "override $type promote to front page option" => [
        'title' => $this->t("Override %name promote to front page option.", ["%name" => $label]),
      ],
      "override $type sticky option" => [
        'title' => $this->t("Override %name sticky option.", ["%name" => $label]),
      ],
      "override $type revision option" => [
        'title' => $this->t("Override %name revision option.", ["%name" => $label]),
      ],
      "enter $type revision log entry" => [
        'title' => $this->t("Enter %name revision log entry.", ["%name" => $label]),
      ],
      "override $type authored on option" => [
        'title' => $this->t("Override %name authored on option.", ["%name" => $label]),
      ],
      "override $type authored by option" => [
        'title' => $this->t("Override %name authored by option.", ["%name" => $label]),
      ],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static($container->get('config.factory'));
  }

}
