<?php

// Load the Tourist model
require_once __DIR__ . '/../models/Tourist.php';

// Create the model instance
$touristModel = new Tourist();

/**
 * CREATE
 */
$newId = $touristModel->create([
    'name'     => 'Ana',
    'lastname' => 'Gomez',
    'age'      => 28,
    'mail'     => 'ana@test.com',
    'phone'    => '+34123456789',
    'idiom_id' => 1,
    'type'     => 'individual'
]);

/**
 * READ (by ID)
 */
$tourist = $touristModel->find($newId);

/**
 * READ (all)
 */
$allTourists = $touristModel->all();

/**
 * UPDATE
 */
$touristModel->update($newId, [
    'type'  => 'vip',
    'phone' => '+34999999999'
]);

/**
 * DELETE
 */
$touristModel->delete($newId);
