<style>
    .FileSizeError {
        margin-top: 10px;
        color: red;
        width: 100%;
        position: absolute;
        display: none;
        bottom: -21px;
    }

    @media screen and (max-width : 450px) {
        .FileSizeError {
            font-size: 12px !important;
            line-height: 15px !important;
        }

    }
</style>
<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Listing Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(4, $edit) }}
        </div>
    </div>


    <div class="rentals-main-listing responsive-screen car-image-box" id="listing_images">
        <div class="rental-title-listing">
            <h1>Upload Images</h1>
        </div>
        <div class="box-content p-0 tm_listing_car_images">
            <input type="hidden" name="id" id="listing_id"
                value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="4">

            <div class="car-img-box border-0">
                <p>Click an image to edit. We accept .jpg or .png files up to 3MB. <span id="tot"></span></p>
                <div class="insert-img " id="image-upload-container">
                    <div id="gallery">
                        @if ($listing && $listing->images && count($listing->images) > 0)
                            @foreach ($listing->images as $i)
                                <div class="listing-image listing-image-{{ $i->id }}">
                                    <img src="{{ url($i->file) }}" alt="" class="image_display">
                                    <img src="/img/remove.png" class="remove-image"
                                        onclick="deleteImageServer({{ $i->id }})" />
                                </div>
                            @endforeach
                        @endif
                        <output class="image_display">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                                fill="none">
                                <path
                                    d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                                    fill="#336AEA" />
                            </svg>
                            <label for="image_upload" id="image-upload-label">
                                Add Image
                            </label>
                            <p class="FileSizeError" id="image_upload_Error"
                                style="max-width: 100%;margin-top: 10px;
                color: red;">Error! File
                                size
                                must be less than 2mb</p>
                        </output>
                    </div>
                    {{-- This will always b present to trigger upload, just like clicking the 'browse' button below will --}}

                </div>
                <div class="progress-box">
                    <div class="d-flex align-items-center justify-content-between" style="margin-bottom: 14px;">
                        <div class="d-flex align-items-center progress-txt" style="gap: 8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path
                                    d="M20 8.94C19.9896 8.84813 19.9695 8.75763 19.94 8.67V8.58C19.8919 8.47718 19.8278 8.38267 19.75 8.3L13.75 2.3C13.6673 2.22222 13.5728 2.15808 13.47 2.11H13.38C13.2784 2.05174 13.1662 2.01434 13.05 2H7C6.20435 2 5.44129 2.31607 4.87868 2.87868C4.31607 3.44129 4 4.20435 4 5V19C4 19.7956 4.31607 20.5587 4.87868 21.1213C5.44129 21.6839 6.20435 22 7 22H17C17.7956 22 18.5587 21.6839 19.1213 21.1213C19.6839 20.5587 20 19.7956 20 19V9C20 9 20 9 20 8.94ZM14 5.41L16.59 8H15C14.7348 8 14.4804 7.89464 14.2929 7.70711C14.1054 7.51957 14 7.26522 14 7V5.41ZM18 19C18 19.2652 17.8946 19.5196 17.7071 19.7071C17.5196 19.8946 17.2652 20 17 20H7C6.73478 20 6.48043 19.8946 6.29289 19.7071C6.10536 19.5196 6 19.2652 6 19V5C6 4.73478 6.10536 4.48043 6.29289 4.29289C6.48043 4.10536 6.73478 4 7 4H12V7C12 7.79565 12.3161 8.55871 12.8787 9.12132C13.4413 9.68393 14.2044 10 15 10H18V19Z"
                                    fill="#336AEA" />
                            </svg>
                            <h1 id="uploaded_file_names"></h1>
                        </div>
                        <div class="d-flex align-items-center progress-txt-dummy" style="gap: 8px;">
                            <h1><span id="uploaded_size"></span> of <span id="total_size"></span></h1>
                            <div id="cancelButton">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M15 9L9 15" stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M9 9L15 15" stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <progress id="file_progress" value="0" max="100"></progress>
                </div>
                <div class="browse-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"
                        fill="none">
                        <path
                            d="M11.6133 10.2805L14.6666 7.21385V20.0005C14.6666 20.3541 14.8071 20.6933 15.0572 20.9433C15.3072 21.1934 15.6463 21.3338 16 21.3338C16.3536 21.3338 16.6927 21.1934 16.9428 20.9433C17.1928 20.6933 17.3333 20.3541 17.3333 20.0005V7.21385L20.3866 10.2805C20.5106 10.4055 20.658 10.5047 20.8205 10.5724C20.983 10.6401 21.1573 10.6749 21.3333 10.6749C21.5093 10.6749 21.6836 10.6401 21.8461 10.5724C22.0085 10.5047 22.156 10.4055 22.28 10.2805C22.4049 10.1566 22.5041 10.0091 22.5718 9.84662C22.6395 9.68414 22.6744 9.50986 22.6744 9.33385C22.6744 9.15783 22.6395 8.98356 22.5718 8.82108C22.5041 8.6586 22.4049 8.51113 22.28 8.38718L16.9466 3.05385C16.8198 2.93246 16.6703 2.83731 16.5066 2.77385C16.182 2.64049 15.8179 2.64049 15.4933 2.77385C15.3296 2.83731 15.1801 2.93246 15.0533 3.05385L9.71996 8.38718C9.59564 8.5115 9.49703 8.65908 9.42975 8.82151C9.36247 8.98394 9.32784 9.15803 9.32784 9.33385C9.32784 9.50966 9.36247 9.68375 9.42975 9.84618C9.49703 10.0086 9.59564 10.1562 9.71996 10.2805C9.84428 10.4048 9.99186 10.5034 10.1543 10.5707C10.3167 10.638 10.4908 10.6726 10.6666 10.6726C10.8424 10.6726 11.0165 10.638 11.179 10.5707C11.3414 10.5034 11.489 10.4048 11.6133 10.2805ZM28 16.0005C27.6463 16.0005 27.3072 16.141 27.0571 16.391C26.8071 16.6411 26.6666 16.9802 26.6666 17.3338V25.3338C26.6666 25.6875 26.5262 26.0266 26.2761 26.2767C26.0261 26.5267 25.6869 26.6672 25.3333 26.6672H6.66663C6.313 26.6672 5.97387 26.5267 5.72382 26.2767C5.47377 26.0266 5.33329 25.6875 5.33329 25.3338V17.3338C5.33329 16.9802 5.19282 16.6411 4.94277 16.391C4.69272 16.141 4.35358 16.0005 3.99996 16.0005C3.64634 16.0005 3.3072 16.141 3.05715 16.391C2.8071 16.6411 2.66663 16.9802 2.66663 17.3338V25.3338C2.66663 26.3947 3.08805 27.4121 3.8382 28.1623C4.58834 28.9124 5.60576 29.3338 6.66663 29.3338H25.3333C26.3942 29.3338 27.4116 28.9124 28.1617 28.1623C28.9119 27.4121 29.3333 26.3947 29.3333 25.3338V17.3338C29.3333 16.9802 29.1928 16.6411 28.9428 16.391C28.6927 16.141 28.3536 16.0005 28 16.0005Z"
                            fill="#336AEA" />
                    </svg>
                    <div class="text-center">
                        Browse and chose the files you want to upload from your Device
                        <label for="image_upload">
                            Browse
                            <input id="image_upload" type="file" name="images" onchange="populate_gallery()"
                                multiple />
                        </label>
                    </div>
                    <div id="status"></div>
                    <div class="d-flex align-items-center justify-content-between" style="padding : 0 20px">
                        <button class="exit" onclick="update_form(-1)">
                            <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
                        </button>
                        <button type="button" class="start" onclick="upload_data()">
                            <a href="javascript:void(0)" style="color: white; text-decoration: none;">Continue</a>
                        </button>
                    </div>
                </div>
            </div>

            <script>
                var tot = document.getElementById('tot');
                var imagesInput = document.getElementById('image_upload');
                const statusDiv = document.getElementById('status');
                const progressbar = document.getElementById('file_progress');

                const e_uploaded_file_names = document.getElementById('uploaded_file_names');
                const e_uploaded_size = document.getElementById('uploaded_size');
                const e_total_size = document.getElementById('total_size');
                const cancelButton = document.getElementById('cancelButton');

                let xhr = null;
                let successCount = 0;
                const filenames = [];

                var gallery = document.getElementById('gallery');

                function deleteImageServer(index) {
                    console.log(index);
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    });

                    $(`.listing-image-${index}`).remove();

                    $.ajax({
                        type: "POST",
                        url: '{{ route('owner.listing.delete-image') }}',
                        data: {
                            'id': index,
                        },
                        success: function(response) {
                            // console.log(response);
                        },
                        error: function(error) {
                            console.error(error);
                        },
                    });
                }
                let UploadedFiles = []

                function populate_gallery() {
                    let HeavyFile = true
                    var files = document.getElementById('image_upload').files;
                    var filesArr = Array.from(files)
                    Object.values(files).forEach(element => {
                        // console.log(files)
                        if (element.size / (1024 * 1024) > 4) {
                            HeavyFile = false
                        } else {
                            UploadedFiles.push(element)
                            // console.log(UploadedFiles)
                        }
                    });
                    if (HeavyFile) {
                        document.querySelector(`#image_upload_Error`).style.display = "none"
                        var imgs = UploadedFiles;
                        console.log(UploadedFiles)
                        var total = imgs.length;
                        gallery.innerHTML = `
                        <output class="image_display">
                            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                                fill="none">
                                <path
                                    d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                                    fill="#336AEA" />
                            </svg>
                            <label for="image_upload" id="image-upload-label">
                                Add Image
                            </label>
                            <p class="FileSizeError" id="image_upload_Error" style="max-width: 100%;margin-top: 10px;
                color: red;">Error! File size must be less than 2mb</p>
                        </output>`
                        for (let i = 0; i < imgs.length; i++) {
                            var reader = new FileReader();
                            reader.onload = function(event) {
                                gallery.innerHTML += `
                                    <div class="listing-image">
                                        <img src="${event.target.result}" alt="" class="image_display">
                                        <img src="/img/remove.png" class="remove-image" onclick="deleteImage(this.parentNode, '${imgs[i].name}')" />
                                    </div>`;
                            }
                            reader.readAsDataURL(imgs[i]);
                        }
                    } else {
                        document.querySelector(`#image_upload_Error`).style.display = "block"
                    }
                    // console.log(total);

                }

                function deleteImage(imageDiv, name) {
                    imageDiv.remove();
                    UploadedFiles = UploadedFiles.filter(x => x.name != name);
                    console.log(UploadedFiles);
                }

                // function populate_gallery() {

                //     var files = document.getElementById('image_upload').files;
                //     var imgs = imagesInput.files;
                //     var total = imgs.length;

                //     for (var i = 0; i < files.length; i++) {
                //         var file = files[i];
                //         var reader = new FileReader();

                //         reader.onload = function(e) {
                //             var img = document.createElement('img');
                //             img.src = e.target.result;
                //             img.style.maxWidth = '200px'; // Adjust max-width as needed
                //             gallery.appendChild(img);
                //         };

                //         reader.readAsDataURL(file);
                //     }
                // }




                // function populate_gallery() {
                //     var imgs = imagesInput.files;
                //     var html = '';
                //     var total = imgs.length;
                //     var done = 0;
                //     for(let i of imgs){
                //         getBase64(i).then(
                //         b => {
                //             gallery.innerHTML = gallery.innerHTML + `<div class="listing-image"><img src="${b}" alt="" class="image_display"><img src="/img/remove.png" class="remove-image" onclick="deleteImage('${done}')"/></div>`;
                //             done++;
                //         }
                //         );
                //     }
                //     console.log(gallery.innerHTML)
                //     gallery.innerHTML += `
    //     <output class="image_display">
    //         <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42" fill="none">
    //             <path d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z" fill="#336AEA" />
    //         </svg>
    //         <label for="image_upload" id="image-upload-label">
    //             Add Image
    //         </label>
    //     </output>
    //     `;
                // } 



                function upload_data() {
                    var listing_images = {!! json_encode($listing ? $listing->images : []) !!};
                    // console.log('listing_images '+ listing_images.length);
                    // if (listing_images.length > 0) {
                    //     update_form();
                    //     return;
                    // }
                    const files = UploadedFiles;
                    if (files.length === 0) {
                        notifier.alert('No files Selected');
                        // statusDiv.textContent = 'No files selected.';
                        return;
                    }
                    filenames.push(...Array.from(files).map(file => file.name));

                    const formData = new FormData();
                    formData.set('model', 'Listing');
                    formData.set('id', listing_id);

                    for (let i = 0; i < files.length; i++) {
                        formData.append('images[]', UploadedFiles[i]);
                    }

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route('owner.image.upload') }}', true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', "{{ csrf_token() }}");

                    xhr.onreadystatechange = () => {
                        if (xhr.readyState === 4) {
                            if (xhr.status === 200) {
                                successCount++;
                                // get uplaoded file name
                                // const currentFileName = filenames.shift();

                                // notifier.success(`Image ${currentFileName} uploaded successfully.`);
                                notifier.success('All images uploaded successfully.');
                                setTimeout(() => {
                                    update_form();
                                }, 3000);
                                if (successCount === files.length) {
                                    notifier.success('All images uploaded successfully.');
                                }
                            } else {
                                statusDiv.textContent = 'Error uploading files.';
                            }
                            cancelButton.style.display = 'none';
                        }
                    };

                    xhr.upload.addEventListener('progress', (event) => {
                        cancelButton.addEventListener('click', () => {
                            xhr.abort();
                            notifier.alert('Upload cancelled.');
                            progressbar.value = 0;
                        });
                        if (event.lengthComputable) {
                            const percent = (event.loaded / event.total) * 100;
                            const currentFileIndex = Math.floor((files.length - 1) * (event.loaded / event.total));
                            const currentFile = files[currentFileIndex];
                            const totalSize = Array.from(files).reduce((acc, file) => acc + file.size, 0);
                            const uploadedSize = Array.from(files).slice(0, currentFileIndex + 1).reduce((acc, file) =>
                                acc + file.size, 0);

                            e_uploaded_file_names.innerHTML = currentFile.name;
                            e_uploaded_size.innerHTML = `${(uploadedSize / 1024 / 1024).toFixed(2)} MB`;
                            e_total_size.innerHTML = `${(totalSize / 1024 / 1024).toFixed(2)} MB`;

                            progressbar.value = Math.round(percent);

                        }
                    });

                    xhr.send(formData);
                }
            </script>
        </div>

    </div>
</div>
