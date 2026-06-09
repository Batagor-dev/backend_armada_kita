<?php

namespace App\DataTables;

use App\Models\Vehicles;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class VehiclesDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->addColumn('image_preview', function ($row) {
                return '<img src="' . $row->primary_image_url . '"
                            alt="' . e($row->name) . '"
                            width="60"
                            height="60"
                            class="rounded object-fit-cover">';
            })
            ->addColumn('vehicle_name', function ($row) {
                $license = $row->license_plate ? ' <span class="text-muted">(' . e($row->license_plate) . ')</span>' : '';
                return '<strong>' . e($row->name) . '</strong>' . $license . ($row->model ? '<br><small class="text-muted">' . e($row->model) . '</small>' : '');
            })
            ->addColumn('brand_name', function ($row) {
                return $row->brand ? e($row->brand->name) : '-';
            })
            ->addColumn('category_name', function ($row) {
                return $row->vehiclecategories ? e($row->vehiclecategories->name) : '-';
            })
            ->addColumn('price', function ($row) {
                return 'Rp ' . number_format($row->daily_price, 0, ',', '.');
            })
            ->addColumn('featured_badge', function ($row) {
                return $row->featured 
                    ? '<span class="badge bg-success">Yes</span>' 
                    : '<span class="badge bg-secondary">No</span>';
            })
            ->addColumn('action', function ($row) {
                $edit = '<a href="' . route('vehicle.edit', $row->uuid) . '"
                            class="btn btn-sm btn-text-secondary rounded-pill btn-icon"
                            data-bs-toggle="tooltip"
                            title="Edit">
                            <i class="ri ri-edit-line icon-20px"></i>
                          </a>';

                $delete = '
                    <form action="' . route('vehicle.destroy', $row->uuid) . '"
                          method="POST"
                          style="display:inline-block;"
                          class="delete-form">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="button"
                                class="btn btn-sm btn-text-secondary rounded-pill btn-icon delete-btn"
                                data-id="' . $row->uuid . '"
                                data-bs-toggle="tooltip"
                                title="Delete">
                            <i class="ri ri-delete-bin-line icon-20px"></i>
                        </button>
                    </form>';

                return $edit . ' ' . $delete;
            })
            ->rawColumns(['image_preview', 'vehicle_name', 'featured_badge', 'action']);
    }

    public function query(Vehicles $model)
    {
        return $model->newQuery()->with(['brand', 'vehiclecategories']);
    }

    public function html()
    {
        return $this->builder()
            ->setTableId('vehicles-table')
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
                    'searchPlaceholder' => 'Search vehicle...',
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

            Column::computed('image_preview')
                ->title('Image')
                ->searchable(false)
                ->orderable(false)
                ->width(60),

            Column::computed('vehicle_name')
                ->title('Vehicle Info')
                ->searchable(true)
                ->orderable(true),

            Column::computed('brand_name')
                ->title('Brand'),

            Column::computed('category_name')
                ->title('Category'),

            Column::computed('price')
                ->title('Daily Price')
                ->orderable(true),

            Column::computed('featured_badge')
                ->title('Featured')
                ->searchable(false)
                ->orderable(true)
                ->width(80),

            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->width(120),
        ];
    }

    protected function filename(): string
    {
        return 'Vehicles_' . date('YmdHis');
    }
}
