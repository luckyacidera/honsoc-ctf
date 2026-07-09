<?php
class SystemModel extends BaseModel
{
    public function services(): array
    {
        return $this->fetchAll('SELECT * FROM system_services ORDER BY sort_order, id');
    }

    public function setting(string $key, string $default = ''): string
    {
        $row = $this->fetch('SELECT setting_value FROM system_settings WHERE setting_key = ?', [$key]);
        return $row ? (string)$row['setting_value'] : $default;
    }

    public function setSetting(string $key, string $value): void
    {
        $this->execute('INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, $value]);
    }
}
