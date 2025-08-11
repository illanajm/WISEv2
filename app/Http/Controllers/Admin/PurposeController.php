<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyPurposeRequest;
use App\Http\Requests\StorePurposeRequest;
use App\Http\Requests\UpdatePurposeRequest;
use App\Models\Purpose;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class PurposeController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('purpose_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->ajax()) {
            $query = Purpose::query()->select(sprintf('%s.*', (new Purpose)->table));
            $table = Datatables::of($query);

            $table->addColumn('placeholder', '&nbsp;');
            $table->addColumn('actions', '&nbsp;');

            $table->editColumn('actions', function ($row) {
                $viewGate      = 'purpose_show';
                $editGate      = 'purpose_edit';
                $deleteGate    = 'purpose_delete';
                $crudRoutePart = 'purposes';

                return view('partials.datatablesActions', compact(
                    'viewGate',
                    'editGate',
                    'deleteGate',
                    'crudRoutePart',
                    'row'
                ));
            });

            $table->editColumn('id', function ($row) {
                return $row->id ? $row->id : '';
            });
            $table->editColumn('code', function ($row) {
                return $row->code ? $row->code : '';
            });

            $table->rawColumns(['actions', 'placeholder']);

            return $table->make(true);
        }

        return view('admin.purposes.index');
    }

    public function create()
    {
        abort_if(Gate::denies('purpose_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purposes.create');
    }

    public function store(StorePurposeRequest $request)
    {
        $purpose = Purpose::create($request->all());

        return redirect()->route('admin.purposes.index');
    }

    public function edit(Purpose $purpose)
    {
        abort_if(Gate::denies('purpose_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purposes.edit', compact('purpose'));
    }

    public function update(UpdatePurposeRequest $request, Purpose $purpose)
    {
        $purpose->update($request->all());

        return redirect()->route('admin.purposes.index');
    }

    public function show(Purpose $purpose)
    {
        abort_if(Gate::denies('purpose_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.purposes.show', compact('purpose'));
    }

    public function destroy(Purpose $purpose)
    {
        abort_if(Gate::denies('purpose_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $purpose->delete();

        return back();
    }

    public function massDestroy(MassDestroyPurposeRequest $request)
    {
        $purposes = Purpose::find(request('ids'));

        foreach ($purposes as $purpose) {
            $purpose->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
