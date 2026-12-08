<?php

namespace App\Models\Knowledgebase\Appraisals;

enum AppraisalFieldType: string
{
    case TEXT = 'text';
    case TEXTAREA = 'textarea';
    case RICHTEXT = 'richtext';
    case NUMBER = 'number';
    case FILE = 'file';

    public static function toArray(): array
    {
        return [
            self::TEXT->value,
            self::TEXTAREA->value,
            self::RICHTEXT->value,
            self::NUMBER->value,
            self::FILE->value,
        ];
    }
}
