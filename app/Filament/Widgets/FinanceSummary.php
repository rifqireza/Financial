<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Transaction;
use Filament\Forms\Concerns\InteractsWithForms;

class FinanceSummary extends Widget implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.widgets.finance-summary';

    public ?int $selected_income_id = null;

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Select::make('selected_income_id')
                ->options(
                    Transaction::where('user_id', auth()->id())
                        ->whereHas('category', fn($q) => $q->where('type', 'income'))
                        ->orderBy('transaction_date', 'desc')
                        ->pluck('description', 'id')
                )
                ->default("Pendapatan Terakhir")
                ->disableLabel()
                ->reactive()
                ->searchable(),
        ];
    }

    public function getData(): array
    {
        if (!$this->selected_income_id) {
            $lastIncome = Transaction::where('user_id', auth()->id())
                ->whereHas('category', fn ($q) => $q->where('type', 'income'))
                ->orderBy('transaction_date', 'desc')
                ->first();
            
            if (!$lastIncome) {
                return ['income' => 0, 'expense' => 0, 'balance' => 0];
            }

            return $this->getDetailTransactions($lastIncome->transaction_date, now());
        }

        $selected = Transaction::find($this->selected_income_id);
        $startDate = $selected->transaction_date;

        $nextIncome = Transaction::where('user_id', auth()->id())
            ->whereHas('category', fn ($query) => $query->where('type', 'income'))
            ->where('transaction_date', '>', $startDate)
            ->orderBy('transaction_date', 'asc')
            ->first();

        $endDate = $nextIncome ? $nextIncome->transaction_date : now();

        return $this->getDetailTransactions($startDate, $endDate);
    }

    public function getDetailTransactions($startDate, $endDate): array {
        $query = Transaction::where('user_id', auth()->id())
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        $income = (clone $query)->whereHas('category', fn ($query) => $query->where('type', 'income'))->sum('amount');
        $expense = (clone $query)->whereHas('category', fn ($query) => $query->where('type', 'expense'))->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }
}

        })->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }
}
