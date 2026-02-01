<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="CPRAS API",
 *     version="1.0.0",
 *     description="Multitenant SaaS Billing System API for Government Agencies",
 *     @OA\Contact(
 *         email="support@cpras.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="CPRAS API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Enter your Sanctum bearer token (without 'Bearer' prefix)"
 * )
 *
 * @OA\Tag(
 *     name="Authentication",
 *     description="API endpoints for user authentication"
 * )
 *
 * @OA\Tag(
 *     name="Vendors",
 *     description="API endpoints for vendor management"
 * )
 *
 * @OA\Tag(
 *     name="Invoices",
 *     description="API endpoints for invoice management"
 * )
 */
abstract class Controller
{
    //
}
