/*=============================================
=            PAGES AND COMPONENTS             =
=============================================*/
interface ICardData {
  image?: string;
  smallScreensImageUrl: string;
  bigScreensImageUrl: string;
  maxWidth: string;
  width: string;
  cardBadge?: string;
  cardTitle: string;
  cardDescription?: string;
  cardCaption: number;
  discount: number;
  itemLink?: string;
  btnText?: string;
  brandColor?: boolean;
  className?: string;
  startingAt?: boolean;
}

interface ILayout {
  title: string;
  description: string;
  children: ReactNode | string;
}

interface INavBar {
  children?: ReactNode;
  transparentBg?: boolean;
}

interface ISectionHeader {
  title: string;
  caption: string;
  linkText: string;
  LinkHref: string;
}

interface ICustomerFave {
  category: string;
  imgUrl: string;
  name: string;
  slug: string;
  price: number;
  linkHref: string;
}

interface IBlogData {
  blogImgUrl: string;
  blogTitle: string;
  blogText: string;
  blogDate: string;
  blogLinkHref: string;
}
/*=====  End of PAGES AND COMPONENTS   ======*/

/*=============================================
=                AUTHENTICATION               =
=============================================*/
interface IUserLogin {
  email: string;
  password: string;
}

interface IUserRegistrationData {
  name: string;
  email: string;
  password: string;
  phone_no: string;
  address: string;
}

interface ILoginData {
  email: string;
  password: string;
}

interface IErrorData {
  success: boolean;
  message: string;
  // data: {}
  error?: {
    email?: string[];
    phone_no?: string[];
    password?: string[];
    phone_no?: string[];
    address?: string[];
  };
}

interface IErrorResponse {
  response?: {
    data?: {
      message: string;
      status?: string | number | boolean;
    };
  };
}

interface IUserLoginResponse {
  user: {
    id: string | number;
    name: string;
    email: string;
    phone_no: string;
    role: string;
    is_active: boolean;
    address?: string | null;
    email_verified_at?: Date | null;
    meta?: any;
    created_at: Date;
    updated_at: Date;
  };
  token: string;
}
/*=====      End of AUTHENTICATION     ======*/

/*=============================================
=                 MENU PAGE                   =
=============================================*/
interface ICategory {
  description: string;
  id: number;
  image: string;
  is_active: boolean;
  name: string;
  slug: string;
}

type TProductType = {
  id: number;
  name: string;
  price: number;
  discount: number;
  description: string;
  image: string;
  slug?: string;
  categories?: ICategory[];
  extras?: Array<number | string>;
  is_active?: boolean;

  // id: number
  // name: string
  // description?: string // Make description optional
  // slug?: string // Make slug optional
  // price: number
  // image: string
  // categories?: ICategory[]
};

type TUseProductContextType = {
  productsData: TProductType[];
  isProductsDataLoading: boolean;
  isProductsDataError: boolean;
};
/*=====     End of MENU PAGE BLOCK     ======*/

/*===================================================
=              ORDER CARD & EXTRAs CARD             =
===================================================*/
interface IOrderPlusExtraModalProps {
  toggleModal: () => void;
  slug: string | undefined;
  handleClick: () => void;
}

interface TOrderCard {
  imgURL: string;
  orderName: string;
  orderDescription: string;
  orderPrice: number;
  discountedOrderPrice: number;
  singleProductsData: any;
}

type TCartItem = {
  id?: number | string;
  slug: string;
  extras: Array<TCartExtrasData>;
  image?: Array<string>;
  is_active?: boolean;
  name?: string;
  price: number | string;
  discount: number | string;
  description?: string;
  quantity: number;
  order_qty: number;
};

type IExtrasData = Omit<TCartExtrasData, "quantity">;

type TCartExtrasData = {
  id: number | string;
  image: Array<string>;
  name: string;
  price: number | string;
  slug: string;
  is_active: boolean;
  quantity: number;
};

interface TExtrasCard {
  key: number;
  imgURL: string;
  extrasName: string;
  extraPrice: number;
  singleProductsDataSlug: string;
  extra: IExtrasData;
}

type Store = {
  id: number;
  name: string;
  slug: string;
};

interface StoreData {
  stores: Store[];
}
/*=====    End of ORDER CARD & EXTRAs CARD   ======*/

/*=============================================
=            ORDER HISTORY PAGE            =
=============================================*/
type TOrderHistoryCard = {
  reference: string;
  created_at: Date;
  carts_id_length: number;
  delivery_type: string;
  total_amount: string | number;
};

type TOrderHistoryCardData = {
  created_at: Date;
  reference: string;
  carts_id: number[];
  delivery_type: string;
  delivery_address?: string;
  delivery_fee?: string;
  id: number;
  meta?: string;
  order_status: string;
  store_id: number;
  total_amount: string;
  updated_at: Date;
  user_id: number;
};
/*=====  END OF ORDER HISTORY PAGE  ======*/

/*=============================================
=               MEAL PLANS DATA               =
=============================================*/

/*----------  MEAL PLAN CARD  ----------*/
type TMealPlanDuration = {
  days: number;
  pdf_url?: string;
  price: number;
};

interface IMealPlanCardProps {
  id: number;
  name: string;
  description: string;
  image: string;
  duration: TMealPlanDuration[];
  minDays: number;
  maxDays: number;
  minPrice: number;
  maxPrice: number;
  minDiscountPrice: number;
  maxDiscountPrice: number;
  reverseCard: boolean;
  linkUrl: string;
  downloadLink?: string;
}

type TMealPlanCardData = {
  id: number;
  name: string;
  description: string;
  image: Array<string>;
  plan_types: Array<TMealPlanDuration>;
};
/*----------  END OF MEAL PLAN CARD  ----------*/

/*----------  MEAL PLAN PAGE ----------*/
type TPlanDuration = {
  days: number;
  pdf_url: string;
  price: number;
};

type TPlanTypes = {
  description: string;
  duration: Array<TPlanDuration>;
  id: number;
  image: Array<string>;
  is_active: boolean;
  name: string;
  slug: string;
};

type TMealPlansData = {
  description: string;
  email: string;
  id: number;
  image: Array<string>;
  is_active: boolean;
  name: string;
  // duration: TPlanDuration[]
  plan_types: Array<TPlanTypes>;
  slug: string;
};
/*----------  END OF MEAL PLAN PAGE ----------*/
/*=====     End of MEAL PLANS DATA     ======*/

/*=============================================
=            BEGINING OF STORE LOCATION TYPES          =
=============================================*/

interface TStoreLocationData {
  address: string;
  created_at: string;
  delivery_option: string;
  id: number | string;
  image: string;
  is_active: boolean;
  name: string;
  phone_no: string;
  slug: string;
  updated_at: string;
}

/*=====  End of STORE LOCATION TYPES  ======*/
