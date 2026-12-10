<?php
declare(strict_types=1);

namespace SpalatorieCovoare\Framework\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

final class ComandaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metriPatrati' => ['required', 'integer', 'between:2,300', static function (string $attribute, mixed $value, Closure $fail): void {
                if (!is_int($value)) {
                    $fail('Suprafața trebuie să fie un număr întreg JSON.');
                }
            }],
            'laDomiciliu' => ['required', 'boolean', static function (string $attribute, mixed $value, Closure $fail): void {
                if (!is_bool($value)) {
                    $fail('Domiciliu trebuie să fie boolean JSON.');
                }
            }],
        ];
    }
}
