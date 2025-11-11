<?php

namespace Drupal\bulk_image_regeneration\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Controller for bulk image regeneration.
 */
class BulkImageRegenerationController extends ControllerBase {

  /**
   * Process batch operations via AJAX.
   *
   * @param \Symfony\Component\HttpFoundation\Request $request
   *   The current request.
   *
   * @return \Symfony\Component\HttpFoundation\JsonResponse
   *   A simple JSON response for health/progress checks.
   */
  public function processBatch(Request $request): JsonResponse {
    // This endpoint can be used for AJAX progress updates if needed
    return new JsonResponse(['status' => 'ok']);
  }

}
