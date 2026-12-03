@extends('admin.layouts.app') @section('title')
<title>Dashbaord - {{general()->title}} | {{general()->subtitle}}</title>
@endsection @section('contents')
<div class="content-header row"></div>
<div class="content-body">
    @include('admin.alerts')

    @php
        $cards = [
            ['value' => $reports['posts'],       'label' => 'Posts',       'icon' => 'fas fa-file-alt',  'color' => 'primary', 'route' => route('admin.posts')],
            ['value' => $reports['pages'],       'label' => 'Pages',       'icon' => 'fas fa-copy',      'color' => 'danger',  'route' => route('admin.pages')],
            ['value' => $reports['medias'],      'label' => 'Media Files', 'icon' => 'fas fa-images',    'color' => 'success', 'route' => route('admin.medies')],
            ['value' => $reports['subscribers'], 'label' => 'Subscribers', 'icon' => 'fas fa-user-tag',  'color' => 'warning', 'route' => route('admin.subscribes')],
        ];
    @endphp

    <div class="row grouped-multiple-statistics-card">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @foreach($cards as $card)
                        <div class="col-lg-6 col-xl-3 col-sm-6 col-12">
                            <a href="{{ $card['route'] }}" class="d-flex align-items-start mb-sm-1 mb-xl-0 {{ $loop->last ? '' : 'border-right-blue-grey border-right-lighten-5' }}" style="color: inherit;">
                                <span class="card-icon {{ $card['color'] }} d-flex justify-content-center mr-3">
                                    <i class="{{ $card['icon'] }} font-large-2 p-1"></i>
                                </span>
                                <div class="stats-amount mr-3">
                                    <h3 class="heading-text text-bold-600">{{ $card['value'] }}</h3>
                                    <p class="sub-heading">{{ $card['label'] }}</p>
                                </div>
                                <span class="inc-dec-percentage">
                                    <small class="info"><i class="fa fa-arrow-up"></i> Totals</small>
                                </span>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row match-height">
        <div class="col-xl-12 col-lg-12">
            <div class="card active-users">
                <div class="card-header border-0">
                    <h4 class="card-title">Latest Posts</h4>
                    <div class="heading-elements">
                        <a href="{{ route('admin.postsAction',['create']) }}" class="btn btn-sm btn-primary">New Post</a>
                    </div>
                </div>
                <div class="card-content">
                    <div class="table-responsive position-relative card-body">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="min-width: 60px;">SL</th>
                                    <th style="min-width: 350px;">Post Title</th>
                                    <th style="min-width: 80px;">Image</th>
                                    <th style="min-width: 200px;">Category</th>
                                    <th style="min-width: 80px;">Status</th>
                                    <th style="min-width: 160px;">Action/Author</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $i=>$post)
                                <tr>
                                    <td>{{ $posts->firstItem() + $i }}</td>
                                    <td>
                                        <span>{{ $post->name }}</span>
                                        <br />
                                        <span style="color: #ccc;"><i class="fa fa-calendar" style="color: #1ab394;"></i> {{ $post->created_at->format('d-m-Y') }}</span>
                                    </td>
                                    <td style="padding: 5px; text-align: center;">
                                        <img src="{{ asset($post->image()) }}" style="max-width: 70px; max-height: 50px;" />
                                    </td>
                                    <td>
                                        @foreach($post->postCategories as $j=>$ctg) {{ $j==0 ? '' : '-' }} {{ $ctg->name }} @endforeach
                                    </td>
                                    <td>
                                        @if($post->status=='active')
                                        <span class="badge badge-success">Active</span>
                                        @elseif($post->status=='inactive')
                                        <span class="badge badge-danger">Inactive</span>
                                        @else
                                        <span class="badge badge-danger">Draft</span>
                                        @endif
                                    </td>
                                    <td style="padding: 5px;">
                                        <a href="{{ route('admin.postsAction',['edit',$post->id]) }}" class="btn btn-sm btn-info">Edit</a>
                                        <br />
                                        <span style="color: #ccc;">
                                            <i class="fa fa-user" style="color: #1ab394;"></i>
                                            {{ Str::limit($post->user ? $post->user->name : 'No Author', 15) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center">No posts yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $posts->links('pagination') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
