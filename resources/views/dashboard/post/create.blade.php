@include('dashboard.fragment._errors')
<form action="{{ route('post.store') }}" method="post">
    @csrf
    <label for="">Title</label>
    <input type="text" name="title">
    <label for="">Slug</label>
    <input type="text" name="slug">
    <label for="">Categoria</label>
    <select name="category_id" id="">
        <option value=""></option>
        @foreach ($categories as $title => $id)
            <option value="{{ $id }}">{{ $title }}</option>
        @endforeach
    </select>
    <label for="">Posteado</label>
    <select name="posted" id="">
        <option value="not">No</option>
        <option value="yes">Si</option>
    </select>
    <label for="">Contenido</label>
    <textarea name="content"></textarea>
    <label for="">Descripción</label>
    <textarea name="description"></textarea>
    <button type="submit">Enviar</button>
</form>
