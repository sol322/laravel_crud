@extends('boards.layout')

@section('content')

게시판 리스트
  <a href="/boards/create">글쓰기</a>
  <a href="{{ route('boards.create') }}">글쓰기</a>

  <table border="1">
    <tr>
      <th>No</th>
      <td>제목</td>
      <td>작성일</td>
      <td>관리</td>
    </tr>

    @foreach($lists as $ls)
    <tr>
      <td>{{ $ls -> id }}</td>
      <td>{{ $ls -> subject }}</td>
      <td>{{ $ls -> created_at }}</td>
      <td>
        <a href="{{ route('boards.show', $ls -> id) }}">보기</a>
        <a href="{{ route('boards.edit', $ls -> id) }}">수정</a>
        
        <form action="{{ route('boards.destroy', $ls->id)}}" method="post">
          @csrf
          @method('DELETE')
          <button type="submit">삭제</button>
        </form>
      </td>
    </tr>
    @endforeach


  </table>
  
@endsection

