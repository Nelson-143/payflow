<?php $__env->startSection('content'); ?>
<div class="container-xl">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h2><?php echo e(__('Create Your Custom Ads')); ?></h2>
                    <p class="text-muted"><?php echo e(__('Upload an image and customize your ad with overlays, watermarks, and adjustments')); ?> 📸
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('ads.generator.upload')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                         
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <div class="row mb-3">
                            <div class="col-md-6 text-center"> 
                                <h4><?php echo e(__('Upload Image')); ?></h4>
                                <div class="card p-3 border rounded">
                                    <img id="image-preview" class="img-fluid rounded shadow-sm" src="<?php echo e(asset('assets/img/demo/image-placeholder.svg')); ?>" alt="Preview" />
                                    <input type="file" class="form-control mt-2" id="image" name="photo" accept="image/*" onchange="previewImage();">
                                    <small class="text-muted">JPG or PNG, max 1MB</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4><?php echo e(__('Customize Ad')); ?></h4>
                                <label class="form-label"><?php echo e(__('Overlay Text')); ?></label>
                                <input type="text" class="form-control" name="overlay_text" placeholder="Enter promotional text">
                                
                                <label class="form-label mt-2"> <?php echo e(__('Watermark')); ?> (<?php echo e(__('optional')); ?>)</label>
                                <input type="text" class="form-control" name="watermark" placeholder="Enter watermark text">
                                
                                <label class="form-label mt-2"><?php echo e(__('Color Adjustments')); ?></label>
                                <select class="form-select" name="color_filter">
                                    <option value="none"><?php echo e(__('None')); ?></option>
                                    <option value="grayscale"><?php echo e(__('Grayscale')); ?></option>
                                    <option value="sepia"><?php echo e(__('Sepia')); ?></option>
                                    <option value="contrast"><?php echo e(__('High Contrast')); ?></option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg"><?php echo e(__('Generate Ad')); ?></button>
                        </div>
                    </form>

                    <!-- Display the generated ad image -->
                    <?php if(isset($ad_image)): ?>
                        <div class="mt-4 text-center">
                            <h4><?php echo e(__('Generated Ad')); ?></h4>
                            <img src="<?php echo e($ad_image); ?>" alt="Generated Ad" class="img-fluid rounded shadow-sm">
                            <a href="<?php echo e($ad_image); ?>" download="generated-ad.png" class="btn btn-success mt-3"><?php echo e(__('Download Ad')); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage() {
    var input = document.getElementById('image');
    var preview = document.getElementById('image-preview');
    var file = input.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.tabler', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\rstoresV1R\payflow\resources\views\Adsgenerator\index.blade.php ENDPATH**/ ?>