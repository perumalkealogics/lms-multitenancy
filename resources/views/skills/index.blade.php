@extends('backend.master')
@push('styles')
    <style>
        .skill-status-toggle {
            cursor: pointer;
        }
    </style>
@endpush

@section('mainContent')
    {!! generateBreadcrumb() !!}

    <section class="admin-visitor-area up_st_admin_visitor">
        <div class="container-fluid p-0">
            <div class="white-box">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="box_header common_table_header d-flex justify-content-between align-items-center">
                            <h3 class="mb-0 mr-30">{{ __('Skills Library') }}</h3>
                            <ul class="d-flex">
                                <li>
                                    <button class="primary-btn radius_30px fix-gr-bg" data-bs-toggle="modal"
                                        data-bs-target="#addSkillModal">
                                        <i class="ti-plus"></i> {{ __('Add Skill') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="QA_section QA_section_heading_custom check_box_table">
                            <div class="QA_table">
                                <div class="">
                                    <table id="lms_table" class="table Crm_table_active3">
                                        <thead>
                                            <tr>
                                                <th scope="col">{{ __('SL') }}</th>
                                                <th scope="col">{{ __('Skill Name') }}</th>
                                                <th scope="col">{{ __('Category') }}</th>
                                                <!-- <th scope="col">{{ __('Status') }}</th> -->
                                                <th scope="col">{{ __('Created On') }}</th>
                                                <th scope="col">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($skills as $key => $skill)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $skill->name }}</td>
                                                    <td>{{ $skill->category }}</td>
                                                    <!-- <td>
                                                        <label class="switch_toggle" for="active_checkbox{{ $skill->id }}">
                                                            <input type="checkbox"
                                                                class="skill-status-toggle"
                                                                id="active_checkbox{{ $skill->id }}"
                                                                {{ $skill->status == 'Active' ? 'checked' : '' }}
                                                                data-id="{{ $skill->id }}">
                                                            <i class="slider round"></i>
                                                        </label>
                                                    </td> -->
                                                    <td>{{ $skill->created_at->format('d M Y') }}</td>
                                                    <td>
                                                        <div class="dropdown CRM_dropdown">
                                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                                id="dropdownMenuButton{{ $skill->id }}" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                {{ __('Action') }}
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-right"
                                                                aria-labelledby="dropdownMenuButton{{ $skill->id }}">
                                                                <li>
                                                                    <a class="dropdown-item editSkillBtn" href="#"
                                                                        data-id="{{ $skill->id }}"
                                                                        data-name="{{ $skill->name }}"
                                                                        data-category="{{ $skill->category }}"
                                                                        data-status="{{ $skill->status }}">
                                                                        {{ __('Edit') }}
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        onclick="confirm_modal('{{ route('skills.delete', $skill->id) }}');">
                                                                        {{ __('Delete') }}
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Add Skill Modal -->
                    <div class="modal fade admin-query" id="addSkillModal">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('skills.store') }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h4 class="modal-title">{{ __('Add New Skill') }}</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                                            <i class="ti-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="primary_input_label">{{ __('Skill Name') }}</label>
                                            <input type="text" name="name" class="primary_input_field" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="primary_input_label">{{ __('Category') }}</label>
                                            <input type="text" name="category" class="primary_input_field" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="primary_input_label">{{ __('Status') }}</label>
                                            <select name="status" class="primary_select">
                                                <option value="Active">{{ __('Active') }}</option>
                                                <option value="Inactive">{{ __('Inactive') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="primary-btn tr-bg" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                        <button class="primary-btn fix-gr-bg" type="submit">{{ __('Save Skill') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
