<?php

namespace App\DataTables;

use App\Models\VehicleCategories;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class VehicleCategoriesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $edit = '<a href="'.route('vehicle_categories.edit', $row->uuid).'"
                            class="btn btn-sm btn-text-secondary rounded-pill btn-icon"
                            data-bs-toggle="tooltip"
                            title="Edit">
                            <i class="ri ri-edit-line icon-20px"></i>
                          </a>';

                $delete = '
                    <form action="'.route('vehicle_categories.destroy', $row->uuid).'"
                          method="POST"
                          style="display:inline-block;"
                          class="delete-form">
                        '.csrf_field().method_field('DELETE').'
                        <button type="button"
                                class="btn btn-sm btn-text-secondary rounded-pill btn-icon delete-btn"
                                data-id="'.$row->uuid.'"
                                data-bs-toggle="tooltip"
                                title="Delete">
                            <i class="ri ri-delete-bin-line icon-20px"></i>
                        </button>
                    </form>';

                return $edit.' '.$delete;
            })
            ->rawColumns(['action']);
    }

    public function query(VehicleCategories $model)
    {
        return $model->newQuery();
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('vehicle-categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->responsive(true)
            ->addTableClass('table table-bordered table-hover align-middle bg-white')
            ->parameters([
                'dom' => '<"row mb-3"
                            <"col-md-6 d-flex align-items-center"l>
                            <"col-md-6 d-flex justify-content-end"f>
                          >
                          <"table-responsive"tr>
                          <"row mt-3"
                            <"col-md-6"i>
                            <"col-md-6 d-flex justify-content-end"p
                          >',
                'language' => [
                    'search' => 'Search',
                    'searchPlaceholder' => 'Search category...',
                    'lengthMenu' => '_MENU_ Entries',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'paginate' => [
                        'previous' => '<i class="ri-arrow-left-s-line"></i>',
                        'next' => '<i class="ri-arrow-right-s-line"></i>',
                    ],
                ],
            ]);
    }

    protected function getColumns()
    {
        return [
            Column::make('DT_RowIndex')
                ->title('No')
                ->searchable(false)
                ->orderable(false)
                ->width(30),

            Column::make('name')
                ->title('Category Name'),

            Column::make('description')
                ->title('Description'),

            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'VehicleCategories_' . date('YmdHis');
    }
}
