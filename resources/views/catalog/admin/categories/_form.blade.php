@csrf
<div class="mb-3"><label class="form-label">Category name</label><input class="form-control" name="name" maxlength="120" value="{{ old('name',$category->name??'') }}" required></div>
<div class="mb-3"><label class="form-label">Slug (optional)</label><input class="form-control" name="slug" maxlength="191" value="{{ old('slug',$category->slug??'') }}"></div>
<div class="mb-3"><label class="form-label">Short description</label><input class="form-control" name="short_description" maxlength="255" value="{{ old('short_description',$category->short_description??'') }}"></div>
<div class="mb-3"><label class="form-label">Full description</label><textarea class="form-control" name="description" rows="4">{{ old('description',$category->description??'') }}</textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Icon</label><input class="form-control" name="icon" maxlength="80" value="{{ old('icon',$category->icon??'') }}"></div><div class="col-md-6 mb-3"><label class="form-label">Display order</label><input class="form-control" type="number" min="0" name="sort_order" value="{{ old('sort_order',$category->sort_order??0) }}"></div></div>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active',$category->is_active??true))><label class="form-check-label" for="is_active">Active and visible publicly</label></div>
<button class="btn btn-sv-primary">Save category</button> <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
