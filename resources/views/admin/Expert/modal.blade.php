<div class="modal fade" id="exampleModal{{$expert->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Expert information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <p><img src="{{ asset($expert->image) }}" class="table-expert-thumb" alt="" width="200"></p>
                    <p>ID:{{$expert->id}}</p>
                    <p>Name:{{$expert->name}}</p>
                    <p>Email:{{$expert->email}}</p>
                    <p>Education:{{$expert->education}}</p>
                    <p>Specialization: {{ implode(', ', $expert->specialization) }}</p>

                    <p>Speaks:{{$expert->speaks}}</p>
                    <p>Rate:{{$expert->rate}}</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                  
                  </div>
                </div>
              </div>
            </div>
 