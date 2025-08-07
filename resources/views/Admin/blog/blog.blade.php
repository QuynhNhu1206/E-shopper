@extends('Admin.layouts.master')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tỉnh</h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Tiêu đề</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Mô tả</th>
                                    <th scope="col">Nội dung</th>
                                    <th style="width: 10%;">edit</th>
                                    <th style="width: 10%;">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($blog as $blogs) {
                                ?>
                                    <tr>
                                        <td><?php echo $blogs->id ?></td>
                                        <td><?php echo $blogs->title ?></td>
                                        <td><?php echo $blogs->image ?></td>
                                        <td><?php echo $blogs->description ?></td>
                                        <td><?php echo $blogs->content ?></td>
                                        <td><a href="edit_blog/<?php echo $blogs->id; ?>"> Edit</a></td>
                                        <td><a href="blog/<?php echo $blogs->id; ?>"> Delete</a></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4">
                                        <a href="add_blog"><button id="button">Thêm bài viết mới</button></a>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection