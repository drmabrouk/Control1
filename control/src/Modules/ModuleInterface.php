<?php
namespace Control\Modules;

interface ModuleInterface {
    public function get_id(): string;
    public function get_label(): string;
    public function render(): string;
}
