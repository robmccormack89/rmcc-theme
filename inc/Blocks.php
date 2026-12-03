<?php

namespace Rmcc;
use Timber\Timber;

array_unshift(
  Timber::$dirname,
  'views/blocks',
);

// this class sets things up for our creation of blocks, as a whole, before we have moved onto doing anything for the individual blocks.
class Blocks {

  public function __construct() {
    // block stuff
    add_action('init', array($this, 'register_blocks'));
    add_action('block_categories_all', array($this, 'register_blocks_categories'));
    // add_action('enqueue_block_assets', array($this, 'register_blocks_scripts'));
  }

  // block stuff
  public function register_blocks() {
    register_block_type(__DIR__ . '/blocks/block/block.json');
    register_block_type(__DIR__ . '/blocks/demo/block.json');
    register_block_type(__DIR__ . '/blocks/icon/block.json');
  }
  public function register_blocks_categories($categories) {
    $categories[] = array(
      'slug'  => 'rmcc',
      'title' => 'RMcC'
    );
    return $categories;
  }
  public function register_blocks_scripts() {}

}