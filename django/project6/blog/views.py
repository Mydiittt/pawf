from django.shortcuts import render, get_object_or_404
from django.db.models import Q
from .models import Post

# 1. View untuk Daftar Post (dengan fitur pencarian inovatif)
def post_list(request):
    query = request.GET.get('q') # mengambil input kata kunci dari form navbar
    if query:
        posts = Post.objects.filter(
            Q(title__icontains=query) | Q(body__icontains=query)
        )
    else:
        posts = Post.objects.all()
        
    return render(request, "home.html", {"posts": posts})

# 2. View untuk Detail Post
def post_detail(request, pk):
    post = get_object_or_404(Post, pk=pk)
    return render(request, "post_detail.html", {"post": post})