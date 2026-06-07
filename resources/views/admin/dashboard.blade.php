@extends('layouts.admin')

@section('title','Admin Dashboard')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">Admin Dashboard</div>
    <div class="card-body">

    <div class="row">
            <!-- Categories -->
            <div class="col-md-3">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M64 128C64 110.3 78.3 96 96 96L544 96C561.7 96 576 110.3 576 128L576 160C576 177.7 561.7 192 544 192L96 192C78.3 192 64 177.7 64 160L64 128zM96 240L544 240L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 240zM248 304C234.7 304 224 314.7 224 328C224 341.3 234.7 352 248 352L392 352C405.3 352 416 341.3 416 328C416 314.7 405.3 304 392 304L248 304z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $categoriesCount }}</h2>
                            <p>Categories</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dishes -->
            <div class="col-md-3">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M127.9 78.4C127.1 70.2 120.2 64 112 64C103.8 64 96.9 70.2 96 78.3L81.9 213.7C80.6 219.7 80 225.8 80 231.9C80 277.8 115.1 315.5 160 319.6L160 544C160 561.7 174.3 576 192 576C209.7 576 224 561.7 224 544L224 319.6C268.9 315.5 304 277.8 304 231.9C304 225.8 303.4 219.7 302.1 213.7L287.9 78.3C287.1 70.2 280.2 64 272 64C263.8 64 256.9 70.2 256.1 78.4L242.5 213.9C241.9 219.6 237.1 224 231.4 224C225.6 224 220.8 219.6 220.2 213.8L207.9 78.6C207.2 70.3 200.3 64 192 64C183.7 64 176.8 70.3 176.1 78.6L163.8 213.8C163.3 219.6 158.4 224 152.6 224C146.8 224 142 219.6 141.5 213.9L127.9 78.4zM512 64C496 64 384 96 384 240L384 352C384 387.3 412.7 416 448 416L480 416L480 544C480 561.7 494.3 576 512 576C529.7 576 544 561.7 544 544L544 96C544 78.3 529.7 64 512 64z"/></svg></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $dishesCount }}</h2>
                            <p>Dishes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users -->
            <div class="col-md-3">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M320 312C386.3 312 440 258.3 440 192C440 125.7 386.3 72 320 72C253.7 72 200 125.7 200 192C200 258.3 253.7 312 320 312zM290.3 368C191.8 368 112 447.8 112 546.3C112 562.7 125.3 576 141.7 576L498.3 576C514.7 576 528 562.7 528 546.3C528 447.8 448.2 368 349.7 368L290.3 368z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $usersCount }}</h2>
                            <p>Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders -->
            <div class="col-md-3">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $ordersCount }}</h2>
                            <p>Total Orders</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second row -->
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M272 112C272 85.5 293.5 64 320 64C346.5 64 368 85.5 368 112C368 138.5 346.5 160 320 160C293.5 160 272 138.5 272 112zM272 528C272 501.5 293.5 480 320 480C346.5 480 368 501.5 368 528C368 554.5 346.5 576 320 576C293.5 576 272 554.5 272 528zM112 272C138.5 272 160 293.5 160 320C160 346.5 138.5 368 112 368C85.5 368 64 346.5 64 320C64 293.5 85.5 272 112 272zM480 320C480 293.5 501.5 272 528 272C554.5 272 576 293.5 576 320C576 346.5 554.5 368 528 368C501.5 368 480 346.5 480 320zM139 433.1C157.8 414.3 188.1 414.3 206.9 433.1C225.7 451.9 225.7 482.2 206.9 501C188.1 519.8 157.8 519.8 139 501C120.2 482.2 120.2 451.9 139 433.1zM139 139C157.8 120.2 188.1 120.2 206.9 139C225.7 157.8 225.7 188.1 206.9 206.9C188.1 225.7 157.8 225.7 139 206.9C120.2 188.1 120.2 157.8 139 139zM501 433.1C519.8 451.9 519.8 482.2 501 501C482.2 519.8 451.9 519.8 433.1 501C414.3 482.2 414.3 451.9 433.1 433.1C451.9 414.3 482.2 414.3 501 433.1z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $processingOrders }}</h2>
                            <p>Processing Orders</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><path d="M377.9 130.8C388.3 116.5 385.1 96.5 370.8 86.1C356.5 75.7 336.5 78.9 326.1 93.2L220.1 238.9L182.6 201.4C170.1 188.9 149.8 188.9 137.3 201.4C124.8 213.9 124.8 234.2 137.3 246.7L201.3 310.7C207.9 317.3 217.1 320.7 226.4 320C235.7 319.3 244.3 314.5 249.8 306.9L377.8 130.9zM505.9 266.8C516.3 252.5 513.1 232.5 498.8 222.1C484.5 211.7 464.5 214.9 454.1 229.2L284.1 462.9L214.6 393.4C202.1 380.9 181.8 380.9 169.3 393.4C156.8 405.9 156.8 426.2 169.3 438.7L265.3 534.7C271.9 541.3 281.1 544.7 290.4 544C299.7 543.3 308.3 538.5 313.8 530.9L505.8 266.9z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $deliveredOrders }}</h2>
                            <p>Delivered Orders</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M431.2 476.5L163.5 208.8C141.1 240.2 128 278.6 128 320C128 426 214 512 320 512C361.5 512 399.9 498.9 431.2 476.5zM476.5 431.2C498.9 399.8 512 361.4 512 320C512 214 426 128 320 128C278.5 128 240.1 141.1 208.8 163.5L476.5 431.2zM64 320C64 178.6 178.6 64 320 64C461.4 64 576 178.6 576 320C576 461.4 461.4 576 320 576C178.6 576 64 461.4 64 320z"/></svg>
</i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $cancelledOrders }}</h2>
                            <p>Cancelled Orders</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Third row -->
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="card p-30 card-dash">
                    <div class="media">
                        <div class="media-left meida media-middle">
                            <span><i class="dash-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="50" height="50" 
                         fill="#694b2c"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M192 160L192 144C192 99.8 278 64 384 64C490 64 576 99.8 576 144L576 160C576 190.6 534.7 217.2 474 230.7C471.6 227.9 469.1 225.2 466.6 222.7C451.1 207.4 431.1 195.8 410.2 187.2C368.3 169.7 313.7 160.1 256 160.1C234.1 160.1 212.7 161.5 192.2 164.2C192 162.9 192 161.5 192 160.1zM496 417L496 370.8C511.1 366.9 525.3 362.3 538.2 356.9C551.4 351.4 564.3 344.7 576 336.6L576 352C576 378.8 544.5 402.5 496 417zM496 321L496 288C496 283.5 495.6 279.2 495 275C510.5 271.1 525 266.4 538.2 260.8C551.4 255.2 564.3 248.6 576 240.5L576 255.9C576 282.7 544.5 306.4 496 320.9zM64 304L64 288C64 243.8 150 208 256 208C362 208 448 243.8 448 288L448 304C448 348.2 362 384 256 384C150 384 64 348.2 64 304zM448 400C448 444.2 362 480 256 480C150 480 64 444.2 64 400L64 384.6C75.6 392.7 88.5 399.3 101.8 404.9C143.7 422.4 198.3 432 256 432C313.7 432 368.3 422.3 410.2 404.9C423.4 399.4 436.3 392.7 448 384.6L448 400zM448 480.6L448 496C448 540.2 362 576 256 576C150 576 64 540.2 64 496L64 480.6C75.6 488.7 88.5 495.3 101.8 500.9C143.7 518.4 198.3 528 256 528C313.7 528 368.3 518.3 410.2 500.9C423.4 495.4 436.3 488.7 448 480.6z"/></svg></i></span>
                        </div>
                        <div class="media-body media-text-right">
                            <h2>{{ $totalEarnings }}</h2>
                            <p>Total Earnings</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
