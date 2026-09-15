<div class="container mt-3">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm upload-card">

                <div class="card-body">

                    <h4 class="card-title mb-4">
                        Create a new post 📸
                    </h4>

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">
                                Choose an image
                            </label>

                            <input
                                type="file"
                                name=image
                                class="form-control"
                                accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Caption
                            </label>

                            <textarea
                                class="form-control"
                                name=caption
                                rows="2"
                                placeholder="Write something about your photo..."></textarea>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">
                            <i class="bi bi-cloud-arrow-up"></i>
                            Upload Post
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>