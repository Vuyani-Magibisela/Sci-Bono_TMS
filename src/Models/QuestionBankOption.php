<?php

namespace App\Models;

class QuestionBankOption
{
    public ?int $id = null;
    public int $question_bank_id;
    public string $option_text;
    public ?string $option_image = null;
    public bool $is_correct = false;
    public ?string $match_pair = null;
    public ?int $match_position = null;
    public ?string $feedback = null;
    public int $order_index = 0;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}
