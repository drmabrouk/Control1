<?php

namespace Control\Core;

interface ModuleInterface {
	/**
	 * Get the unique ID of the module.
	 *
	 * @return string
	 */
	public function get_id(): string;

	/**
	 * Get the label of the module (Arabic).
	 *
	 * @return string
	 */
	public function get_label(): string;

	/**
	 * Get the status of the module.
	 *
	 * @return string
	 */
	public function get_status(): string;

	/**
	 * Render the module content.
	 *
	 * @return string
	 */
	public function render(): string;
}
