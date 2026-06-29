<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Transaction;

class FinanceStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $income = Transaction::where('user_id', auth()->id())
            ->whereHas('category', function ($query) {
                $query->where('type', 'income');
            })
            ->sum('amount');
        
        $expense = Transaction::where('user_id', auth()->id())
            ->whereHas('category', function ($query) {
                $query->where('type', 'expense');
            })
            ->sum('amount');
        
        $balance = $income - $expense;

        $savings = Transaction::where('user_id', auth()->id())
            ->whereHas('category', function ($query) {
                $query->where('type', 'savings');
            })
            ->sum('amount');

        return [
            Stat::make('Total Saldo', 'Rp ' . number_format($balance, 0, ',', '.'))
                ->description('Total Saldo Anda')
                ->color($balance >= 0 ? 'success' : 'danger'),
            Stat::make('Total Pemasukan', 'Rp ' . number_format($income, 0, ',', '.'))
                ->description('Total Pemasukan Anda')
                ->color('success'),
            Stat::make('Total Pengeluaran', 'Rp ' . number_format($expense, 0, ',', '.'))
                ->description('Total Pengeluaran Anda')
                ->color('danger'),
            Stat::make('Total Tabungan', 'Rp ' . number_format($savings, 0, ',', '.'))
                ->description('Total Tabungan Anda')
                ->color('info'),
        ];
    }
}
