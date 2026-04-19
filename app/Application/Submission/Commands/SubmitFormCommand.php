<?php

namespace Application\Submission\Commands;

use Infrastructure\Persistence\Models\FormVersionModel;

class SubmitFormCommand
{
    public function __construct(
        public FormVersionModel $formVersion,
        public array $rawData,
        public array $transformedData = [],
        public array $hiddenFields = [] // Lưu các field bị ẩn do logic để bỏ qua validate
    ) {}
}
