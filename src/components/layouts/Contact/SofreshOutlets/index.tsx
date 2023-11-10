import locator from "../../../../assests/images/ContactPage/locations.svg";

const SofreshOutlets = () => {
  return (
    <section className="bg-[#FFFAF4] px-[20px] py-[100px]">
      <div className="container">
        <div className="w-2/2 lg:w-2/5">
          <h2 className="text-[#041D05] font-[600] text-[40px] leading-[50px]">
            Find a So Fresh <span className="text-[#FD9F28]">Outlet</span>
          </h2>
          <p className="text-[#041D05] font-[400] text-[20px] leading-[32px] mt-4">
            To find a So Fresh store, use the search feature, navigate using the
            map, or turn on location services
          </p>
        </div>
        <div className="mt-9">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div className="relative flex items-center w-[75%] h-12 border border-[#E5DFD7] rounded-[4px] focus-within:shadow-lg overflow-hidden">
              <input
                className="peer h-full w-full outline-none bg-[transparent] pl-2"
                type="text"
                id="search"
                placeholder="Find a store"
              />
              <div className="grid place-items-center h-full w-12 text-[#F27E0A]">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  className="h-6 w-6"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                  />
                </svg>
              </div>
            </div>
            <div className="w-full">
              <img src={locator} alt="meal" className="w-full" />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default SofreshOutlets;
