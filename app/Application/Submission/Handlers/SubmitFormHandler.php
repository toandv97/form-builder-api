<?php

namespace Application\Submission\Handlers;

use Application\Submission\Commands\SubmitFormCommand;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;

use Application\Submission\Pipes\EvaluateConditionsPipe;
use Application\Submission\Pipes\ValidateDataPipe;
use Application\Submission\Pipes\TransformDataPipe;
use Application\Submission\Pipes\SaveSubmissionPipe;

use Application\Submission\Jobs\ProcessSubmissionJob;

class SubmitFormHandler
{
    public function __construct(
        private Pipeline $pipeline
    ) {}

    public function handle(SubmitFormCommand $cmd)
    {
        return DB::transaction(function () use ($cmd) {
            return $this->pipeline
                ->send($cmd)
                ->through([
                    EvaluateConditionsPipe::class, // Xử lý logic ẩn/hiện
                    ValidateDataPipe::class,      // Validate động
                    TransformDataPipe::class,     // Chuyển đổi dữ liệu
                    SaveSubmissionPipe::class,    // Lưu DB
                ])
                ->then(function ($cmd, $dsfgd) {
                    // 3. Đẩy vào Queue xử lý hậu kỳ (gửi mail, sync CRM...)
                    ProcessSubmissionJob::dispatch($cmd->submission);

                    return $cmd->submission;
                });
        });
    }
}
