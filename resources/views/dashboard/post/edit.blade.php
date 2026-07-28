@include('dashboard.fragment._errors')
<form action="{{ route('post.update', $post->id) }}" method="post">
    @method('PATCH')
    @csrf
    <label for="">Title</label>
    <input type="text" name="title" value="{{ $post->title }}">
    <label for="">Slug</label>
    <input type="text" name="slug" value="{{ $post->slug }}">
    <label for="">Categoria</label>
    <select name="category_id" id="">
        <option value=""></option>
        @foreach ($categories as $title => $id)
            <option {{ $post->category_id == $id ? 'selected' : '' }} value="{{ $id }}">{{ $title }}</option>
        @endforeach
    </select>
    <label for="">Posteado</label>
    <select name="posted" id="">
        <option value="not" {{ $post->posted == 'not' ? 'selected' : '' }}>No</option>
        <option value="yes" {{ $post->posted == 'yes' ? 'selected' : '' }}>Si</option>
    </select>
    <label for="">Contenido</label>
    <textarea name="content" >{{ $post->content }}</textarea>
    <label for="">Descripción</label>
    <textarea name="description">{{ $post->description }}</textarea>
    <button type="submit">Enviar</button>
</form>
