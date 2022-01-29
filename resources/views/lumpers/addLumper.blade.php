
        <div class="card">

            {!! Form::open(['route' => 'lumpers.store']) !!}

            <div class="card-body">

                <div class="row">
                    <!-- Load Id Field -->
                    <div class="form-group col-sm-6">
                        {!! Form::label('load_id', 'Load Id:') !!}
                        <input type="text" class="form-control" disabled value="{{$load->loadNumber}}">
                        <input type="text" name="load_id" hidden value=" {{$load->id}}">
                    </div>

                    <!-- Lumper Field -->
                    <div class="form-group col-sm-6">
                        {!! Form::label('lumper', 'Lumper:') !!}
                        {!! Form::number('lumper', null, ['class' => 'form-control']) !!}
                    </div>

                    <!-- Notes Field -->
                    <div class="form-group col-sm-12 col-lg-12">
                        {!! Form::label('notes', 'Notes:') !!}
                        {!! Form::textarea('notes', null, ['class' => 'form-control', 'rows'=>2]) !!}
                    </div>

                </div>

            </div>

            <div class="card-footer">
                {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
                <a href="{{ route('lumpers.index') }}" class="btn btn-default">Cancel</a>
            </div>

            {!! Form::close() !!}

        </div>
