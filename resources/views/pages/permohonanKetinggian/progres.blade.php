@extends('layouts/index')

@section('content')
@section('content')
<div class="main-content" style="min-height: 562px;">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <form action="{{ route('ketinggian.progres') }}" method="POST">
                        @csrf
                       <div class="card">
                        <div class="col-md-12-18 col-md-20 col-lg-12 mt-12">
                            <div class="form-group">
                                <label><h5> Nama : </h5></label>
                                <textarea class="form-control" name="progres_nama"  required readonly>{{ Auth::user()->name }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for=""><h5> Lokasi : </h5> </label>
                                <button onclick="getLocation()">Set Lokasi</button><p id="lokasi"></p>
                                <input type="hidden" name="progres_long" id="long" readonly> 
                                <input type="hidden" name="progres_laat" id="laat" readonly>
                                <div id="maps"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for=""><h5> Foto Pekerjaan : </h5> </label>
                            <div id="my_camera"></div>
                            <input type=button value="Take Snapshot" onClick="take_snapshot()">
                            <input type="hidden" name="progres_dokumen_foto" id="dokumen">
                            </div> 
                            <div id="results" ></div>
                            <div id="my_result"></div>

                            <div class="form-group">
                            <label for=""><h5> Keterangan : </h5> </label>
                            <input type="hiffen" name="progres_keterangan" required class="form-control">
                            </div>
                        </div>
                       </div>
                        <button type="submit" class="btn btn-primary m-t-15 waves-effect" id="save">Selesai</button>
                    </form>
                </div>
            </div>
        </div>
     
        
</div>
</div>
</div>
</section>

{{-- tampilan hasil progres --}}
{{-- @foreach ($data_progres as $p => $data)
<div class="main-content" style="min-height: 562px;">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                        @csrf
                       <div class="card">
                        <div class="col-md-12-18 col-md-20 col-lg-12 mt-12">
                            <tr>
                                {{-- <td class="p-0 text-center">{{ $i + 1 }}</td>
                                <td class="font-weight-600">{{ $i->nik }}</td>
                                <td class="font-weight-600">{{ $k->nama }}</td>
                                <td class="text-truncate">{{ $k->departemen }}</td>
                                <td class="text-truncate">{{ $k->grade_karyawan }}</td> --}}
                            {{-- </tr>
                        </div>
                       </div>
                </div>
            </div>
        </div>
</div>
@endforeach  --}}
</div>
</section>
</div>
@endsection


@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

<style>
    #my_camera{
         width: 320px;
         height: 240px;
         border: 1px solid black;
    }
    </style>

@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places&callback=initAutocomplete" async defer></script>
<script>
    const x = document.getElementById("lokasi");
    
    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);
      } else { 
        x.innerHTML = "Geolocation is not supported by this browser.";
      }
    }
    
    function showPosition(position) {
      x.innerHTML = "Latitude: " + position.coords.latitude + 
      "<br>Longitude: " + position.coords.longitude;
      document.getElementById('long').value = position.coords.longitude;
      document.getElementById('laat').value = position.coords.latitude;
      document.getElementById('maps').innerHTML = `<iframe 
  width="300" 
  height="170" 
  frameborder="0" 
  scrolling="no" 
  marginheight="0" 
  marginwidth="0" 
  src="https://maps.google.com/maps?q=`+position.coords.latitude+`,`+position.coords.longitude+`&hl=es&z=14&amp;output=embed"
 >
 </iframe>
 <small>
   <a 
    href="https://maps.google.com/maps?q='+`+position.coords.latitude+`+','+`+position.coords.longitude+`+'&hl=es;z=14&amp;output=embed" 
    style="color:#0000FF;text-align:left" 
    target="_blank"
   >
     Lihat Map Lebih Besar
   </a>
 </small>`;
    }
    </script>

<script type="text/javascript" src="{{ asset('js/webcam.min.js') }}"></script>

<script language="JavaScript">
    Webcam.set({
         width: 320,
         height: 240,
         image_format: 'jpeg',
         jpeg_quality: 90
    });
    Webcam.attach( '#my_camera' );
    
    function take_snapshot() {
     
        // take snapshot and get image data
        Webcam.snap( function(data_uri) {
            // display results in page
            document.getElementById('results').innerHTML = 
              '<img src="'+data_uri+'"/>';
            document.getElementById('dokumen').value = data_uri;
        } );
    }
    </script>
@endpush