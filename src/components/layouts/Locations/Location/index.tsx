import locator from "../../../../assests/images/LocationsPage/locator.svg";
import LocationCard from "../LocatorCard";
import locations from "../outlets";

const Location = () => {
  return (
    <section className="bg-[#fffaf4]">
      <div className="container flex">
        <div className="pt-16 px-6 md:px-0">
          <div className="w-full md:w-1/2">
            <div className="relative flex items-center w-[75%] h-12 border border-[#E5DFD7] rounded-[4px] focus-within:shadow-lg overflow-hidden">
              <input
                className="peer h-full w-full outline-none bg-[transparent] pl-2"
                type="text"
                id="search"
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
          </div>

          <h4 className="my-4 text-[#041D0566] text-[14px] leading-[17px] font-medium">
            Found 58 stores
          </h4>

          <div className="w-full grid grid-cols-1 lg:grid-cols-2">
            <div className="w-full h-[520px] overflow-y-auto flex flex-col gap-4">
              {locations.map((location) => (
                <LocationCard
                  key={location.id}
                  imageSrc={location.imageSrc}
                  name={location.name}
                  address={location.address}
                  services={location.services}
                  phone={location.phone}
                />
              ))}
            </div>

            <div className="w-full h-[300px] md:h-[520px] flex py-10 lg:py-0">
              <img
                src={locator}
                alt="location"
                className="w-full object-cover"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default Location;
